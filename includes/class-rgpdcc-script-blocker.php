<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Permite bloquear scripts de terceros hasta que el usuario dé su
 * consentimiento a la categoría correspondiente.
 *
 * Uso en el tema o en otros plugins:
 *
 *   <script type="text/plain" data-rgpdcc-category="marketing" data-rgpdcc-src="https://ejemplo.com/pixel.js"></script>
 *
 *   <script type="text/plain" data-rgpdcc-category="statistics">
 *       // código inline que solo se ejecuta si se acepta "statistics"
 *   </script>
 *
 * El JS del frontend (cookie-consent.js) se encarga de "reactivar" estos
 * bloques cuando corresponde, convirtiendo type="text/plain" en
 * type="text/javascript" o inyectando el script real.
 */
class RGPDCC_Script_Blocker {

	public function __construct() {
		// También proveemos un helper de plantilla para desarrolladores.
		add_action( 'init', array( $this, 'register_shortcode' ) );
	}

	/**
	 * Shortcode [rgpdcc_script category="marketing"]...js aquí...[/rgpdcc_script]
	 * útil para bloquear manualmente scripts pegados en el editor de WordPress.
	 */
	public function register_shortcode() {
		add_shortcode( 'rgpdcc_script', array( $this, 'render_shortcode' ) );
	}

	public function render_shortcode( $atts, $content = '' ) {
		$atts = shortcode_atts(
			array(
				'category' => 'statistics',
				'src'      => '',
			),
			$atts,
			'rgpdcc_script'
		);

		$category = sanitize_key( $atts['category'] );

		if ( ! empty( $atts['src'] ) ) {
			return sprintf(
				'<script type="text/plain" data-rgpdcc-category="%1$s" data-rgpdcc-src="%2$s"></script>',
				esc_attr( $category ),
				esc_url( $atts['src'] )
			);
		}

		return sprintf(
			'<script type="text/plain" data-rgpdcc-category="%1$s">%2$s</script>',
			esc_attr( $category ),
			$content // El propio autor del contenido controla este código; no se escapa para no romper el JS.
		);
	}

	/**
	 * Helper estático para que otros desarrolladores comprueben consentimiento
	 * en PHP (por ejemplo, antes de hacer echo de un script en el footer).
	 *
	 * OJO: en el primer render de página el servidor no puede saber todavía
	 * qué eligió el usuario si es la primera visita; esta función solo es
	 * fiable para visitas posteriores gracias a la cookie de consentimiento.
	 */
	public static function has_consent( $category ) {
		$cookie_name = 'rgpdcc_consent';

		if ( empty( $_COOKIE[ $cookie_name ] ) ) {
			return false;
		}

		$raw = wp_unslash( $_COOKIE[ $cookie_name ] );
		$data = json_decode( $raw, true );

		if ( ! is_array( $data ) || empty( $data['categories'] ) ) {
			return false;
		}

		return ! empty( $data['categories'][ $category ] );
	}
}
