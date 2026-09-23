<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Implementa Google Consent Mode v2.
 *
 * - Inyecta gtag('consent','default', {...denied...}) en el <head>, ANTES
 *   de cualquier script de Google (gtag.js, GA4, Ads), tal y como exige Google.
 * - Carga gtag.js / GA4 si hay un Measurement ID configurado.
 * - El JS del banner llama a gtag('consent','update', {...}) cuando el
 *   usuario acepta/rechaza/personaliza.
 */
class RGPDCC_Consent_Mode {

	public function __construct() {
		// Prioridad 1 para que se ejecute lo antes posible dentro de wp_head.
		add_action( 'wp_head', array( $this, 'print_consent_default' ), 1 );
		add_action( 'wp_head', array( $this, 'maybe_print_gtag_snippet' ), 2 );
	}

	/**
	 * Mapa categoría interna -> parámetros de Consent Mode v2.
	 */
	public static function category_map() {
		return array(
			'necessary'   => array( 'security_storage' ), // Siempre 'granted', no se declara explícitamente.
			'preferences' => array( 'personalization_storage', 'functionality_storage' ),
			'statistics'  => array( 'analytics_storage' ),
			'marketing'   => array( 'ad_storage', 'ad_user_data', 'ad_personalization' ),
		);
	}

	/**
	 * Imprime el estado por defecto (denegado) antes de cualquier tag de Google.
	 */
	public function print_consent_default() {
		if ( ! RGPDCC_Settings::get( 'consent_mode_enabled', true ) ) {
			return;
		}

		$redaction = RGPDCC_Settings::get( 'ads_data_redaction', true ) ? 'true' : 'false';
		?>
		<!-- RGPD Cookie Consent: Google Consent Mode v2 (default) -->
		<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('consent', 'default', {
			'ad_storage': 'denied',
			'ad_user_data': 'denied',
			'ad_personalization': 'denied',
			'analytics_storage': 'denied',
			'personalization_storage': 'denied',
			'functionality_storage': 'denied',
			'security_storage': 'granted',
			'wait_for_update': 500
		});
		gtag('set', 'ads_data_redaction', <?php echo esc_js( $redaction ); ?>);
		<?php if ( RGPDCC_Settings::get( 'url_passthrough', false ) ) : ?>
		gtag('set', 'url_passthrough', true);
		<?php endif; ?>
		</script>
		<?php
	}

	/**
	 * Si hay un GA4 Measurement ID o un Ads Conversion ID configurado,
	 * carga gtag.js y el evento 'config' correspondiente.
	 * Se marca como categoría "statistics"/"marketing" para el bloqueador
	 * de scripts, pero al usar Consent Mode el propio script de Google
	 * respeta el estado de consentimiento internamente.
	 */
	public function maybe_print_gtag_snippet() {
		if ( ! RGPDCC_Settings::get( 'consent_mode_enabled', true ) ) {
			return;
		}

		$ga4_id = trim( (string) RGPDCC_Settings::get( 'ga4_measurement_id', '' ) );
		$ads_id = trim( (string) RGPDCC_Settings::get( 'ads_conversion_id', '' ) );

		if ( empty( $ga4_id ) && empty( $ads_id ) ) {
			return;
		}

		$primary_id = ! empty( $ga4_id ) ? $ga4_id : $ads_id;
		?>
		<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $primary_id ); ?>"></script>
		<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		<?php if ( ! empty( $ga4_id ) ) : ?>
		gtag('config', '<?php echo esc_js( $ga4_id ); ?>');
		<?php endif; ?>
		<?php if ( ! empty( $ads_id ) ) : ?>
		gtag('config', '<?php echo esc_js( $ads_id ); ?>');
		<?php endif; ?>
		</script>
		<?php
	}
}
