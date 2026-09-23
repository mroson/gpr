<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Gestión centralizada de los ajustes del plugin.
 */
class RGPDCC_Settings {

	const OPTION_KEY = 'rgpdcc_settings';

	/**
	 * Valores por defecto de todos los ajustes.
	 */
	public static function get_defaults() {
		return array(
			// Textos del banner.
			'banner_title'          => __( 'Utilizamos cookies', 'rgpd-cookie-consent' ),
			'banner_text'           => __( 'Usamos cookies propias y de terceros para mejorar tu experiencia, analizar el tráfico y personalizar contenido y publicidad. Puedes aceptar todas, rechazarlas o configurar tus preferencias.', 'rgpd-cookie-consent' ),
			'policy_url'            => '',
			'accept_button_text'    => __( 'Aceptar todas', 'rgpd-cookie-consent' ),
			'reject_button_text'    => __( 'Rechazar todas', 'rgpd-cookie-consent' ),
			'settings_button_text'  => __( 'Configurar', 'rgpd-cookie-consent' ),
			'save_button_text'      => __( 'Guardar preferencias', 'rgpd-cookie-consent' ),
			'policy_link_text'      => __( 'Más información', 'rgpd-cookie-consent' ),

			// Apariencia (paleta minimalista por defecto: blanco y negro).
			'position'              => 'bottom', // bottom | top | bottom-left | bottom-right.
			'layout'                => 'bar',    // bar | box.
			'color_background'      => '#ffffff',
			'color_text'            => '#111111',
			'color_button_accept'   => '#111111',
			'color_button_reject'   => '#111111',
			'color_button_settings' => '#111111',
			'border_radius'         => 8, // px. Aplica a banner, botones y modal.
			'overlay'               => false,

			// Categorías de cookies.
			'categories'            => array(
				'necessary' => array(
					'label'       => __( 'Necesarias', 'rgpd-cookie-consent' ),
					'description' => __( 'Imprescindibles para el funcionamiento básico del sitio web. No se pueden desactivar.', 'rgpd-cookie-consent' ),
					'locked'      => true,
					'default'     => true,
				),
				'preferences' => array(
					'label'       => __( 'Preferencias', 'rgpd-cookie-consent' ),
					'description' => __( 'Permiten recordar información que cambia el aspecto o comportamiento del sitio (idioma, región, etc.).', 'rgpd-cookie-consent' ),
					'locked'      => false,
					'default'     => false,
				),
				'statistics' => array(
					'label'       => __( 'Estadísticas / Analítica', 'rgpd-cookie-consent' ),
					'description' => __( 'Nos ayudan a entender cómo interactúan los visitantes con el sitio web de forma anónima (Google Analytics).', 'rgpd-cookie-consent' ),
					'locked'      => false,
					'default'     => false,
				),
				'marketing' => array(
					'label'       => __( 'Marketing / Publicidad', 'rgpd-cookie-consent' ),
					'description' => __( 'Se utilizan para mostrar anuncios relevantes y medir la efectividad de las campañas (Google Ads, Facebook, etc.).', 'rgpd-cookie-consent' ),
					'locked'      => false,
					'default'     => false,
				),
			),

			// Google Consent Mode v2.
			'consent_mode_enabled'  => true,
			'ga4_measurement_id'    => '',
			'ads_conversion_id'     => '',
			'url_passthrough'       => false,
			'ads_data_redaction'    => true,

			// Registro de consentimientos.
			'log_consents'          => true,
			'log_retention_days'    => 365,

			// Comportamiento.
			'reconsent_days'        => 180,
			'auto_block_scripts'    => true,
			'respect_do_not_track'  => false,
		);
	}

	/**
	 * Devuelve todos los ajustes fusionando con los valores por defecto.
	 */
	public static function get_all() {
		$saved    = get_option( self::OPTION_KEY, array() );
		$defaults = self::get_defaults();

		$settings = wp_parse_args( $saved, $defaults );

		// Fusión profunda para categorías (por si se añaden nuevas en una actualización).
		if ( isset( $saved['categories'] ) && is_array( $saved['categories'] ) ) {
			$settings['categories'] = wp_parse_args( $saved['categories'], $defaults['categories'] );
		}

		return $settings;
	}

	/**
	 * Devuelve un único ajuste.
	 */
	public static function get( $key, $default = null ) {
		$settings = self::get_all();
		return isset( $settings[ $key ] ) ? $settings[ $key ] : $default;
	}

	/**
	 * Guarda el array completo de ajustes (ya saneado).
	 */
	public static function update( $settings ) {
		update_option( self::OPTION_KEY, $settings );
	}

	/**
	 * Categorías "desbloqueables" (todas menos necesarias) usadas en el frontend.
	 */
	public static function get_optional_categories() {
		$categories = self::get( 'categories', array() );
		return array_filter(
			$categories,
			function ( $cat ) {
				return empty( $cat['locked'] );
			}
		);
	}
}
