<?php
/**
 * Se ejecuta solo cuando el usuario borra el plugin desde wp-admin
 * (no en una simple desactivación).
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Por defecto NO borramos nada para no perder el historial de consentimientos,
// que puede ser necesario como prueba de cumplimiento incluso si se
// desinstala el plugin. Si el administrador quiere una limpieza completa,
// puede definir la constante RGPDCC_REMOVE_ALL_DATA como true en wp-config.php
// antes de eliminar el plugin.

if ( defined( 'RGPDCC_REMOVE_ALL_DATA' ) && true === RGPDCC_REMOVE_ALL_DATA ) {
	global $wpdb;

	delete_option( 'rgpdcc_settings' );
	delete_option( 'rgpdcc_db_version' );

	$table_name = $wpdb->prefix . 'rgpdcc_consent_log';
	$wpdb->query( "DROP TABLE IF EXISTS {$table_name}" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
}
