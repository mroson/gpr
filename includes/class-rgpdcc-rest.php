<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Endpoint REST para registrar el consentimiento elegido por el usuario.
 */
class RGPDCC_REST {

	public function __construct() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	public function register_routes() {
		register_rest_route(
			'rgpdcc/v1',
			'/consent',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'save_consent' ),
				'permission_callback' => array( $this, 'check_permission' ),
				'args'                => array(
					'consent_id' => array(
						'required'          => true,
						'type'              => 'string',
						'validate_callback' => function ( $value ) {
							// Debe parecer un UUID v4, no una cadena arbitraria.
							return is_string( $value ) && preg_match( '/^[a-f0-9-]{20,64}$/i', $value );
						},
					),
					'status'     => array(
						'required' => true,
						'type'     => 'string',
						'enum'     => array( 'accept_all', 'reject_all', 'custom' ),
					),
					'categories' => array(
						'required' => true,
						'type'     => 'object',
					),
					'url'        => array(
						'required' => false,
						'type'     => 'string',
					),
				),
			)
		);
	}

	/**
	 * Deja pasar a cualquier visitante (necesario: la mayoría de peticiones
	 * son de usuarios anónimos que aún no han iniciado sesión), pero exige
	 * un nonce válido de WordPress cuando la petición viene de un usuario
	 * autenticado, para impedir que otra web pueda falsificar (CSRF) un
	 * registro de consentimiento a nombre de ese usuario.
	 */
	public function check_permission( WP_REST_Request $request ) {
		if ( is_user_logged_in() ) {
			$nonce = $request->get_header( 'X-WP-Nonce' );
			if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
				return new WP_Error(
					'rgpdcc_invalid_nonce',
					__( 'Nonce inválido o ausente.', 'rgpd-cookie-consent' ),
					array( 'status' => 403 )
				);
			}
		}
		return true;
	}

	public function save_consent( WP_REST_Request $request ) {
		$consent_id = sanitize_text_field( $request->get_param( 'consent_id' ) );
		$status     = sanitize_text_field( $request->get_param( 'status' ) );
		$categories = $request->get_param( 'categories' );
		$url        = $request->get_param( 'url' );

		if ( ! is_array( $categories ) ) {
			$categories = array();
		}

		// Solo se aceptan las categorías realmente configuradas en el plugin,
		// para que no se pueda inyectar cualquier clave arbitraria en el log.
		$known_categories  = array_keys( RGPDCC_Settings::get( 'categories', array() ) );
		$clean_categories = array();
		foreach ( $categories as $key => $value ) {
			$key = sanitize_key( $key );
			if ( in_array( $key, $known_categories, true ) ) {
				$clean_categories[ $key ] = (bool) $value;
			}
		}

		$id = RGPDCC_Consent_Logger::log(
			array(
				'consent_id' => $consent_id,
				'status'     => $status,
				'categories' => $clean_categories,
				'url'        => $url,
			)
		);

		if ( false === $id ) {
			return rest_ensure_response(
				array(
					'success' => true,
					'logged'  => false,
				)
			);
		}

		return rest_ensure_response(
			array(
				'success' => true,
				'logged'  => true,
				'id'      => $id,
			)
		);
	}
}
