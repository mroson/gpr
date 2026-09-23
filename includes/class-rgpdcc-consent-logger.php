<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Crea y gestiona el registro de consentimientos en base de datos,
 * necesario para poder demostrar cumplimiento RGPD/LOPD-GDD.
 */
class RGPDCC_Consent_Logger {

	/**
	 * Crea la tabla de log en la activación del plugin.
	 */
	public static function create_table() {
		global $wpdb;

		$table_name      = $wpdb->prefix . RGPDCC_TABLE;
		$charset_collate = $wpdb->get_charset_collate();

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$sql = "CREATE TABLE {$table_name} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			consent_id VARCHAR(64) NOT NULL,
			user_id BIGINT(20) UNSIGNED NULL,
			ip_hash VARCHAR(64) NULL,
			user_agent TEXT NULL,
			url TEXT NULL,
			categories TEXT NOT NULL,
			status VARCHAR(20) NOT NULL DEFAULT 'custom',
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			KEY consent_id (consent_id),
			KEY created_at (created_at)
		) {$charset_collate};";

		dbDelta( $sql );
	}

	/**
	 * Inserta un registro de consentimiento.
	 *
	 * @param array $data {
	 *   @type string $consent_id  Identificador único (cookie) del visitante.
	 *   @type array  $categories  Categorías aceptadas => bool.
	 *   @type string $status      'accept_all' | 'reject_all' | 'custom'.
	 * }
	 */
	public static function log( $data ) {
		if ( ! RGPDCC_Settings::get( 'log_consents', true ) ) {
			return false;
		}

		global $wpdb;
		$table_name = $wpdb->prefix . RGPDCC_TABLE;

		$ip     = self::get_client_ip();
		$ip_hash = $ip ? hash( 'sha256', $ip . wp_salt() ) : null;

		$wpdb->insert(
			$table_name,
			array(
				'consent_id' => sanitize_text_field( $data['consent_id'] ),
				'user_id'    => get_current_user_id() ?: null,
				'ip_hash'    => $ip_hash,
				'user_agent' => isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '',
				'url'        => isset( $data['url'] ) ? esc_url_raw( $data['url'] ) : '',
				'categories' => wp_json_encode( $data['categories'] ),
				'status'     => sanitize_text_field( $data['status'] ),
				'created_at' => current_time( 'mysql' ),
			),
			array( '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s' )
		);

		return $wpdb->insert_id;
	}

	/**
	 * Devuelve la IP del visitante teniendo en cuenta proxies habituales.
	 */
	private static function get_client_ip() {
		$keys = array( 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR' );

		foreach ( $keys as $key ) {
			if ( ! empty( $_SERVER[ $key ] ) ) {
				$ip = sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) );
				$ip = trim( explode( ',', $ip )[0] );
				if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
					return $ip;
				}
			}
		}

		return '';
	}

	/**
	 * Devuelve registros paginados para el panel de administración.
	 */
	public static function get_logs( $per_page = 20, $paged = 1 ) {
		global $wpdb;
		$table_name = $wpdb->prefix . RGPDCC_TABLE;

		$offset = ( max( 1, $paged ) - 1 ) * $per_page;

		$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table_name}" );

		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table_name} ORDER BY created_at DESC LIMIT %d OFFSET %d",
				$per_page,
				$offset
			)
		);

		return array(
			'rows'  => $rows,
			'total' => $total,
		);
	}

	/**
	 * Borra registros más antiguos que la retención configurada.
	 */
	public static function purge_old_logs() {
		global $wpdb;
		$table_name = $wpdb->prefix . RGPDCC_TABLE;
		$days       = (int) RGPDCC_Settings::get( 'log_retention_days', 365 );

		if ( $days <= 0 ) {
			return;
		}

		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$table_name} WHERE created_at < DATE_SUB(NOW(), INTERVAL %d DAY)",
				$days
			)
		);
	}
}
