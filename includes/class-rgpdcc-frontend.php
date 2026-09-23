<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renderiza el banner y el modal de configuración en el frontend,
 * y encola los assets necesarios.
 */
class RGPDCC_Frontend {

	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'wp_footer', array( $this, 'render_banner' ) );
	}

	public function enqueue_assets() {
		wp_enqueue_style(
			'rgpdcc-frontend',
			RGPDCC_PLUGIN_URL . 'assets/css/cookie-consent.css',
			array(),
			RGPDCC_VERSION
		);

		wp_enqueue_script(
			'rgpdcc-frontend',
			RGPDCC_PLUGIN_URL . 'assets/js/cookie-consent.js',
			array(),
			RGPDCC_VERSION,
			true
		);

		$settings   = RGPDCC_Settings::get_all();
		$categories = array();

		foreach ( $settings['categories'] as $key => $cat ) {
			$categories[ $key ] = array(
				'label'       => $cat['label'],
				'description' => $cat['description'],
				'locked'      => ! empty( $cat['locked'] ),
				'default'     => ! empty( $cat['default'] ),
			);
		}

		wp_localize_script(
			'rgpdcc-frontend',
			'RGPDCC',
			array(
				'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
				'restUrl'        => esc_url_raw( rest_url( 'rgpdcc/v1/consent' ) ),
				'nonce'          => wp_create_nonce( 'wp_rest' ),
				'categories'     => $categories,
				'consentModeOn'  => (bool) $settings['consent_mode_enabled'],
				'categoryMap'    => RGPDCC_Consent_Mode::category_map(),
				'cookieName'     => 'rgpdcc_consent',
				'cookieDays'     => (int) $settings['reconsent_days'],
				'currentUrl'     => esc_url_raw( home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) ) ),
				'i18n'           => array(
					'savedNotice' => __( 'Preferencias guardadas.', 'rgpd-cookie-consent' ),
				),
			)
		);
	}

	/**
	 * Imprime el HTML del banner + modal de configuración.
	 */
	public function render_banner() {
		$settings = RGPDCC_Settings::get_all();
		$categories = $settings['categories'];

		$position_class = 'rgpdcc-pos-' . sanitize_html_class( $settings['position'] );
		$layout_class   = 'rgpdcc-layout-' . sanitize_html_class( $settings['layout'] );
		?>
		<style>
			#rgpdcc-banner, #rgpdcc-modal {
				--rgpdcc-radius: <?php echo esc_html( (int) $settings['border_radius'] ); ?>px;
			}
		</style>

		<div id="rgpdcc-overlay" class="rgpdcc-overlay" hidden></div>

		<div
			id="rgpdcc-banner"
			class="rgpdcc-banner <?php echo esc_attr( $position_class . ' ' . $layout_class ); ?>"
			role="dialog"
			aria-live="polite"
			aria-label="<?php esc_attr_e( 'Aviso de cookies', 'rgpd-cookie-consent' ); ?>"
			data-overlay="<?php echo ! empty( $settings['overlay'] ) ? '1' : '0'; ?>"
			style="--rgpdcc-bg: <?php echo esc_attr( $settings['color_background'] ); ?>; --rgpdcc-text: <?php echo esc_attr( $settings['color_text'] ); ?>; --rgpdcc-accept: <?php echo esc_attr( $settings['color_button_accept'] ); ?>; --rgpdcc-reject: <?php echo esc_attr( $settings['color_button_reject'] ); ?>; --rgpdcc-settings: <?php echo esc_attr( $settings['color_button_settings'] ); ?>;"
			hidden
		>
			<div class="rgpdcc-banner-content">
				<h3 class="rgpdcc-title"><?php echo esc_html( $settings['banner_title'] ); ?></h3>
				<p class="rgpdcc-text">
					<?php echo wp_kses_post( $settings['banner_text'] ); ?>
					<?php if ( ! empty( $settings['policy_url'] ) ) : ?>
						<a href="<?php echo esc_url( $settings['policy_url'] ); ?>" class="rgpdcc-policy-link" target="_blank" rel="noopener noreferrer">
							<?php echo esc_html( $settings['policy_link_text'] ); ?>
						</a>
					<?php endif; ?>
				</p>
			</div>
			<div class="rgpdcc-banner-actions">
				<button type="button" class="rgpdcc-btn rgpdcc-btn-settings" id="rgpdcc-open-settings">
					<?php echo esc_html( $settings['settings_button_text'] ); ?>
				</button>
				<button type="button" class="rgpdcc-btn rgpdcc-btn-reject" id="rgpdcc-reject-all">
					<?php echo esc_html( $settings['reject_button_text'] ); ?>
				</button>
				<button type="button" class="rgpdcc-btn rgpdcc-btn-accept" id="rgpdcc-accept-all">
					<?php echo esc_html( $settings['accept_button_text'] ); ?>
				</button>
			</div>
		</div>

		<div
			id="rgpdcc-modal"
			class="rgpdcc-modal"
			role="dialog"
			aria-modal="true"
			aria-label="<?php esc_attr_e( 'Configuración de cookies', 'rgpd-cookie-consent' ); ?>"
			hidden
		>
			<div class="rgpdcc-modal-inner">
				<button type="button" class="rgpdcc-modal-close" id="rgpdcc-modal-close" aria-label="<?php esc_attr_e( 'Cerrar', 'rgpd-cookie-consent' ); ?>">&times;</button>
				<h3><?php echo esc_html( $settings['banner_title'] ); ?></h3>
				<p><?php echo wp_kses_post( $settings['banner_text'] ); ?></p>

				<div class="rgpdcc-categories">
					<?php foreach ( $categories as $key => $cat ) : ?>
						<div class="rgpdcc-category">
							<div class="rgpdcc-category-header">
								<label class="rgpdcc-switch">
									<input
										type="checkbox"
										class="rgpdcc-category-toggle"
										data-category="<?php echo esc_attr( $key ); ?>"
										<?php checked( true, ! empty( $cat['default'] ) || ! empty( $cat['locked'] ) ); ?>
										<?php disabled( ! empty( $cat['locked'] ) ); ?>
									>
									<span class="rgpdcc-slider"></span>
								</label>
								<span class="rgpdcc-category-label"><?php echo esc_html( $cat['label'] ); ?></span>
								<?php if ( ! empty( $cat['locked'] ) ) : ?>
									<span class="rgpdcc-badge"><?php esc_html_e( 'Siempre activas', 'rgpd-cookie-consent' ); ?></span>
								<?php endif; ?>
							</div>
							<p class="rgpdcc-category-desc"><?php echo esc_html( $cat['description'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="rgpdcc-modal-actions">
					<button type="button" class="rgpdcc-btn rgpdcc-btn-reject" id="rgpdcc-modal-reject-all">
						<?php echo esc_html( $settings['reject_button_text'] ); ?>
					</button>
					<button type="button" class="rgpdcc-btn rgpdcc-btn-accept" id="rgpdcc-modal-save">
						<?php echo esc_html( $settings['save_button_text'] ); ?>
					</button>
				</div>
			</div>
		</div>
		<?php
	}
}
