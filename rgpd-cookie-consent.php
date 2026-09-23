<?php
/**
 * Plugin Name:       RGPD Cookie Consent
 * Plugin URI:        https://example.com/rgpd-cookie-consent
 * Description:       Banner de consentimiento de cookies con categorías, bloqueo de scripts hasta aceptación, registro de consentimientos y soporte para Google Consent Mode v2 (GA4 / Google Ads).
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            orugaproject
 * Author URI:        mailto:orugaproject@gmail.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       rgpd-cookie-consent
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Salida directa no permitida.
}

// Constantes del plugin.
define( 'RGPDCC_VERSION', '1.0.0' );
define( 'RGPDCC_PLUGIN_FILE', __FILE__ );
define( 'RGPDCC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'RGPDCC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'RGPDCC_DB_VERSION', '1.0' );
define( 'RGPDCC_TABLE', 'rgpdcc_consent_log' );

/**
 * Autoload sencillo de las clases del plugin.
 */
function rgpdcc_load_files() {
	$includes = array(
		'includes/class-rgpdcc-settings.php',
		'includes/class-rgpdcc-consent-logger.php',
		'includes/class-rgpdcc-frontend.php',
		'includes/class-rgpdcc-script-blocker.php',
		'includes/class-rgpdcc-consent-mode.php',
		'includes/class-rgpdcc-admin.php',
		'includes/class-rgpdcc-rest.php',
	);

	foreach ( $includes as $file ) {
		$path = RGPDCC_PLUGIN_DIR . $file;
		if ( file_exists( $path ) ) {
			require_once $path;
		}
	}
}
rgpdcc_load_files();

/**
 * Activación: crea tabla de registro de consentimientos y opciones por defecto.
 */
function rgpdcc_activate() {
	RGPDCC_Consent_Logger::create_table();

	$defaults = RGPDCC_Settings::get_defaults();
	if ( false === get_option( 'rgpdcc_settings' ) ) {
		add_option( 'rgpdcc_settings', $defaults );
	}
	add_option( 'rgpdcc_db_version', RGPDCC_DB_VERSION );

	if ( ! wp_next_scheduled( 'rgpdcc_daily_purge' ) ) {
		wp_schedule_event( time(), 'daily', 'rgpdcc_daily_purge' );
	}

	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'rgpdcc_activate' );

/**
 * Desactivación: quitamos la tarea programada y limpiamos rewrite rules.
 * No borramos datos (ajustes ni registro de consentimientos): eso solo
 * ocurre si el administrador borra el plugin y activa el borrado total
 * en uninstall.php.
 */
function rgpdcc_deactivate() {
	wp_clear_scheduled_hook( 'rgpdcc_daily_purge' );
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'rgpdcc_deactivate' );

/**
 * Purga diaria de registros de consentimiento más antiguos que la
 * retención configurada (menos datos personales guardados = menor
 * superficie en caso de una brecha de seguridad, y cumplimiento del
 * principio de minimización de datos del RGPD).
 */
add_action( 'rgpdcc_daily_purge', array( 'RGPDCC_Consent_Logger', 'purge_old_logs' ) );

/**
 * Inicializa las distintas piezas del plugin.
 */
function rgpdcc_init() {
	load_plugin_textdomain( 'rgpd-cookie-consent', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

	if ( is_admin() ) {
		new RGPDCC_Admin();
	}

	new RGPDCC_Consent_Mode();
	new RGPDCC_Frontend();
	new RGPDCC_Script_Blocker();
	new RGPDCC_REST();
}
add_action( 'plugins_loaded', 'rgpdcc_init' );
