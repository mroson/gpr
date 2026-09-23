<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Panel de administración del plugin.
 */
class RGPDCC_Admin {

	const PAGE_SLUG = 'rgpdcc-settings';

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_init', array( $this, 'handle_save' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
	}

	public function add_menu() {
		add_menu_page(
			__( 'Cookies (RGPD)', 'rgpd-cookie-consent' ),
			__( 'Cookies (RGPD)', 'rgpd-cookie-consent' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render_settings_page' ),
			'dashicons-shield',
			80
		);

		add_submenu_page(
			self::PAGE_SLUG,
			__( 'Ajustes', 'rgpd-cookie-consent' ),
			__( 'Ajustes', 'rgpd-cookie-consent' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render_settings_page' )
		);

		add_submenu_page(
			self::PAGE_SLUG,
			__( 'Registro de consentimientos', 'rgpd-cookie-consent' ),
			__( 'Registro de consentimientos', 'rgpd-cookie-consent' ),
			'manage_options',
			'rgpdcc-log',
			array( $this, 'render_log_page' )
		);
	}

	public function enqueue_admin_assets( $hook ) {
		if ( strpos( $hook, self::PAGE_SLUG ) === false && strpos( $hook, 'rgpdcc-log' ) === false ) {
			return;
		}
		wp_enqueue_style(
			'rgpdcc-admin',
			RGPDCC_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			RGPDCC_VERSION
		);
	}

	/**
	 * Procesa el formulario de ajustes.
	 */
	public function handle_save() {
		if ( ! isset( $_POST['rgpdcc_save_settings'] ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		check_admin_referer( 'rgpdcc_save_settings_action', 'rgpdcc_nonce' );

		$defaults = RGPDCC_Settings::get_defaults();
		$current  = RGPDCC_Settings::get_all();

		$new = $current;

		// Textos.
		$text_fields = array(
			'banner_title',
			'accept_button_text',
			'reject_button_text',
			'settings_button_text',
			'save_button_text',
			'policy_link_text',
		);
		foreach ( $text_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				$new[ $field ] = sanitize_text_field( wp_unslash( $_POST[ $field ] ) );
			}
		}

		if ( isset( $_POST['banner_text'] ) ) {
			$new['banner_text'] = wp_kses_post( wp_unslash( $_POST['banner_text'] ) );
		}

		if ( isset( $_POST['policy_url'] ) ) {
			$new['policy_url'] = esc_url_raw( wp_unslash( $_POST['policy_url'] ) );
		}

		// Apariencia.
		if ( isset( $_POST['position'] ) ) {
			$new['position'] = sanitize_key( wp_unslash( $_POST['position'] ) );
		}
		if ( isset( $_POST['layout'] ) ) {
			$new['layout'] = sanitize_key( wp_unslash( $_POST['layout'] ) );
		}

		$color_fields = array( 'color_background', 'color_text', 'color_button_accept', 'color_button_reject', 'color_button_settings' );
		foreach ( $color_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				$new[ $field ] = sanitize_hex_color( wp_unslash( $_POST[ $field ] ) ) ?: $defaults[ $field ];
			}
		}

		$new['border_radius'] = isset( $_POST['border_radius'] ) ? max( 0, min( 40, (int) $_POST['border_radius'] ) ) : $defaults['border_radius'];

		$new['overlay'] = ! empty( $_POST['overlay'] );

		// Categorías (label/description editables; "necessary" no se puede desbloquear).
		if ( isset( $_POST['categories'] ) && is_array( $_POST['categories'] ) ) {
			$posted_categories = wp_unslash( $_POST['categories'] );
			foreach ( $new['categories'] as $key => $cat ) {
				if ( isset( $posted_categories[ $key ]['label'] ) ) {
					$new['categories'][ $key ]['label'] = sanitize_text_field( $posted_categories[ $key ]['label'] );
				}
				if ( isset( $posted_categories[ $key ]['description'] ) ) {
					$new['categories'][ $key ]['description'] = sanitize_textarea_field( $posted_categories[ $key ]['description'] );
				}
				if ( 'necessary' !== $key ) {
					$new['categories'][ $key ]['default'] = ! empty( $posted_categories[ $key ]['default'] );
				}
			}
		}

		// Google Consent Mode v2.
		$new['consent_mode_enabled'] = ! empty( $_POST['consent_mode_enabled'] );
		$new['ga4_measurement_id']   = isset( $_POST['ga4_measurement_id'] ) ? sanitize_text_field( wp_unslash( $_POST['ga4_measurement_id'] ) ) : '';
		$new['ads_conversion_id']    = isset( $_POST['ads_conversion_id'] ) ? sanitize_text_field( wp_unslash( $_POST['ads_conversion_id'] ) ) : '';
		$new['url_passthrough']      = ! empty( $_POST['url_passthrough'] );
		$new['ads_data_redaction']   = ! empty( $_POST['ads_data_redaction'] );

		// Registro.
		$new['log_consents']       = ! empty( $_POST['log_consents'] );
		$new['log_retention_days'] = isset( $_POST['log_retention_days'] ) ? max( 0, (int) $_POST['log_retention_days'] ) : $defaults['log_retention_days'];

		// Comportamiento.
		$new['reconsent_days']       = isset( $_POST['reconsent_days'] ) ? max( 1, (int) $_POST['reconsent_days'] ) : $defaults['reconsent_days'];
		$new['auto_block_scripts']   = ! empty( $_POST['auto_block_scripts'] );
		$new['respect_do_not_track'] = ! empty( $_POST['respect_do_not_track'] );

		RGPDCC_Settings::update( $new );

		add_settings_error( 'rgpdcc_settings', 'rgpdcc_settings_saved', __( 'Ajustes guardados correctamente.', 'rgpd-cookie-consent' ), 'success' );

		set_transient( 'rgpdcc_admin_notice', __( 'Ajustes guardados correctamente.', 'rgpd-cookie-consent' ), 30 );

		wp_safe_redirect( admin_url( 'admin.php?page=' . self::PAGE_SLUG . '&updated=1' ) );
		exit;
	}

	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$settings = RGPDCC_Settings::get_all();
		include RGPDCC_PLUGIN_DIR . 'includes/views/settings-page.php';
	}

	public function render_log_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$paged    = isset( $_GET['paged'] ) ? max( 1, (int) $_GET['paged'] ) : 1;
		$per_page = 20;
		$data     = RGPDCC_Consent_Logger::get_logs( $per_page, $paged );

		include RGPDCC_PLUGIN_DIR . 'includes/views/log-page.php';
	}
}
