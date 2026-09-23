<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** @var array $settings */
?>
<div class="wrap rgpdcc-wrap">
	<h1><?php esc_html_e( 'RGPD Cookie Consent — Ajustes', 'rgpd-cookie-consent' ); ?></h1>

	<?php if ( isset( $_GET['updated'] ) ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Ajustes guardados correctamente.', 'rgpd-cookie-consent' ); ?></p>
		</div>
	<?php endif; ?>

	<form method="post" action="">
		<?php wp_nonce_field( 'rgpdcc_save_settings_action', 'rgpdcc_nonce' ); ?>
		<input type="hidden" name="rgpdcc_save_settings" value="1" />

		<h2 class="nav-tab-wrapper rgpdcc-tabs">
			<a href="#tab-texts" class="nav-tab nav-tab-active" data-tab="tab-texts"><?php esc_html_e( 'Textos y apariencia', 'rgpd-cookie-consent' ); ?></a>
			<a href="#tab-categories" class="nav-tab" data-tab="tab-categories"><?php esc_html_e( 'Categorías', 'rgpd-cookie-consent' ); ?></a>
			<a href="#tab-consentmode" class="nav-tab" data-tab="tab-consentmode"><?php esc_html_e( 'Google Consent Mode v2', 'rgpd-cookie-consent' ); ?></a>
			<a href="#tab-behaviour" class="nav-tab" data-tab="tab-behaviour"><?php esc_html_e( 'Registro y comportamiento', 'rgpd-cookie-consent' ); ?></a>
		</h2>

		<div id="tab-texts" class="rgpdcc-tab-panel">
			<table class="form-table">
				<tr>
					<th><label for="banner_title"><?php esc_html_e( 'Título del banner', 'rgpd-cookie-consent' ); ?></label></th>
					<td><input type="text" class="regular-text" id="banner_title" name="banner_title" value="<?php echo esc_attr( $settings['banner_title'] ); ?>"></td>
				</tr>
				<tr>
					<th><label for="banner_text"><?php esc_html_e( 'Texto del banner', 'rgpd-cookie-consent' ); ?></label></th>
					<td><textarea class="large-text" rows="4" id="banner_text" name="banner_text"><?php echo esc_textarea( $settings['banner_text'] ); ?></textarea></td>
				</tr>
				<tr>
					<th><label for="policy_url"><?php esc_html_e( 'URL de la política de cookies', 'rgpd-cookie-consent' ); ?></label></th>
					<td><input type="url" class="regular-text" id="policy_url" name="policy_url" value="<?php echo esc_attr( $settings['policy_url'] ); ?>" placeholder="https://tusitio.com/politica-de-cookies"></td>
				</tr>
				<tr>
					<th><label for="policy_link_text"><?php esc_html_e( 'Texto del enlace a la política', 'rgpd-cookie-consent' ); ?></label></th>
					<td><input type="text" class="regular-text" id="policy_link_text" name="policy_link_text" value="<?php echo esc_attr( $settings['policy_link_text'] ); ?>"></td>
				</tr>
				<tr>
					<th><label for="accept_button_text"><?php esc_html_e( 'Texto botón "Aceptar"', 'rgpd-cookie-consent' ); ?></label></th>
					<td><input type="text" class="regular-text" id="accept_button_text" name="accept_button_text" value="<?php echo esc_attr( $settings['accept_button_text'] ); ?>"></td>
				</tr>
				<tr>
					<th><label for="reject_button_text"><?php esc_html_e( 'Texto botón "Rechazar"', 'rgpd-cookie-consent' ); ?></label></th>
					<td><input type="text" class="regular-text" id="reject_button_text" name="reject_button_text" value="<?php echo esc_attr( $settings['reject_button_text'] ); ?>"></td>
				</tr>
				<tr>
					<th><label for="settings_button_text"><?php esc_html_e( 'Texto botón "Configurar"', 'rgpd-cookie-consent' ); ?></label></th>
					<td><input type="text" class="regular-text" id="settings_button_text" name="settings_button_text" value="<?php echo esc_attr( $settings['settings_button_text'] ); ?>"></td>
				</tr>
				<tr>
					<th><label for="save_button_text"><?php esc_html_e( 'Texto botón "Guardar preferencias"', 'rgpd-cookie-consent' ); ?></label></th>
					<td><input type="text" class="regular-text" id="save_button_text" name="save_button_text" value="<?php echo esc_attr( $settings['save_button_text'] ); ?>"></td>
				</tr>
				<tr>
					<th><label for="position"><?php esc_html_e( 'Posición del banner', 'rgpd-cookie-consent' ); ?></label></th>
					<td>
						<select id="position" name="position">
							<?php
							$positions = array(
								'bottom'       => __( 'Barra inferior', 'rgpd-cookie-consent' ),
								'top'          => __( 'Barra superior', 'rgpd-cookie-consent' ),
								'bottom-left'  => __( 'Caja inferior izquierda', 'rgpd-cookie-consent' ),
								'bottom-right' => __( 'Caja inferior derecha', 'rgpd-cookie-consent' ),
							);
							foreach ( $positions as $value => $label ) {
								printf(
									'<option value="%1$s" %2$s>%3$s</option>',
									esc_attr( $value ),
									selected( $settings['position'], $value, false ),
									esc_html( $label )
								);
							}
							?>
						</select>
					</td>
				</tr>
				<tr>
					<th><label for="layout"><?php esc_html_e( 'Diseño', 'rgpd-cookie-consent' ); ?></label></th>
					<td>
						<select id="layout" name="layout">
							<option value="bar" <?php selected( $settings['layout'], 'bar' ); ?>><?php esc_html_e( 'Barra ancha', 'rgpd-cookie-consent' ); ?></option>
							<option value="box" <?php selected( $settings['layout'], 'box' ); ?>><?php esc_html_e( 'Caja compacta', 'rgpd-cookie-consent' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Colores', 'rgpd-cookie-consent' ); ?></th>
					<td>
						<p>
							<label><?php esc_html_e( 'Fondo', 'rgpd-cookie-consent' ); ?>
								<input type="text" class="rgpdcc-color-field" name="color_background" value="<?php echo esc_attr( $settings['color_background'] ); ?>">
							</label>
						</p>
						<p>
							<label><?php esc_html_e( 'Texto', 'rgpd-cookie-consent' ); ?>
								<input type="text" class="rgpdcc-color-field" name="color_text" value="<?php echo esc_attr( $settings['color_text'] ); ?>">
							</label>
						</p>
						<p>
							<label><?php esc_html_e( 'Botón Aceptar', 'rgpd-cookie-consent' ); ?>
								<input type="text" class="rgpdcc-color-field" name="color_button_accept" value="<?php echo esc_attr( $settings['color_button_accept'] ); ?>">
							</label>
						</p>
						<p>
							<label><?php esc_html_e( 'Botón Rechazar', 'rgpd-cookie-consent' ); ?>
								<input type="text" class="rgpdcc-color-field" name="color_button_reject" value="<?php echo esc_attr( $settings['color_button_reject'] ); ?>">
							</label>
						</p>
						<p>
							<label><?php esc_html_e( 'Botón Configurar', 'rgpd-cookie-consent' ); ?>
								<input type="text" class="rgpdcc-color-field" name="color_button_settings" value="<?php echo esc_attr( $settings['color_button_settings'] ); ?>">
							</label>
						</p>
					</td>
				</tr>
				<tr>
					<th><label for="border_radius"><?php esc_html_e( 'Radio de esquinas (border-radius)', 'rgpd-cookie-consent' ); ?></label></th>
					<td>
						<input type="number" min="0" max="40" step="1" id="border_radius" name="border_radius" value="<?php echo esc_attr( $settings['border_radius'] ); ?>" style="width:80px;">
						<span class="description"><?php esc_html_e( 'px. 0 = esquinas totalmente rectas. Se aplica al banner, botones y ventana de configuración.', 'rgpd-cookie-consent' ); ?></span>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Superponer fondo oscuro', 'rgpd-cookie-consent' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="overlay" value="1" <?php checked( ! empty( $settings['overlay'] ) ); ?>>
							<?php esc_html_e( 'Mostrar un fondo oscuro semitransparente detrás del banner (obliga a decidir antes de navegar).', 'rgpd-cookie-consent' ); ?>
						</label>
					</td>
				</tr>
			</table>
		</div>

		<div id="tab-categories" class="rgpdcc-tab-panel" style="display:none;">
			<p><?php esc_html_e( 'Personaliza las categorías de cookies que se mostrarán en el panel de configuración detallado.', 'rgpd-cookie-consent' ); ?></p>
			<?php foreach ( $settings['categories'] as $key => $cat ) : ?>
				<div class="rgpdcc-admin-category">
					<h3>
						<?php echo esc_html( $cat['label'] ); ?>
						<?php if ( ! empty( $cat['locked'] ) ) : ?>
							<span class="description"><?php esc_html_e( '(siempre activa, no se puede desactivar)', 'rgpd-cookie-consent' ); ?></span>
						<?php endif; ?>
					</h3>
					<table class="form-table">
						<tr>
							<th><label for="cat-<?php echo esc_attr( $key ); ?>-label"><?php esc_html_e( 'Etiqueta', 'rgpd-cookie-consent' ); ?></label></th>
							<td><input type="text" class="regular-text" id="cat-<?php echo esc_attr( $key ); ?>-label" name="categories[<?php echo esc_attr( $key ); ?>][label]" value="<?php echo esc_attr( $cat['label'] ); ?>"></td>
						</tr>
						<tr>
							<th><label for="cat-<?php echo esc_attr( $key ); ?>-desc"><?php esc_html_e( 'Descripción', 'rgpd-cookie-consent' ); ?></label></th>
							<td><textarea class="large-text" rows="2" id="cat-<?php echo esc_attr( $key ); ?>-desc" name="categories[<?php echo esc_attr( $key ); ?>][description]"><?php echo esc_textarea( $cat['description'] ); ?></textarea></td>
						</tr>
						<?php if ( 'necessary' !== $key ) : ?>
						<tr>
							<th><?php esc_html_e( 'Activada por defecto', 'rgpd-cookie-consent' ); ?></th>
							<td>
								<label>
									<input type="checkbox" name="categories[<?php echo esc_attr( $key ); ?>][default]" value="1" <?php checked( ! empty( $cat['default'] ) ); ?>>
									<?php esc_html_e( 'Marcar como aceptada por defecto en el panel de configuración (no recomendado para "Marketing").', 'rgpd-cookie-consent' ); ?>
								</label>
							</td>
						</tr>
						<?php endif; ?>
					</table>
				</div>
				<hr>
			<?php endforeach; ?>
		</div>

		<div id="tab-consentmode" class="rgpdcc-tab-panel" style="display:none;">
			<table class="form-table">
				<tr>
					<th><?php esc_html_e( 'Activar Google Consent Mode v2', 'rgpd-cookie-consent' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="consent_mode_enabled" value="1" <?php checked( ! empty( $settings['consent_mode_enabled'] ) ); ?>>
							<?php esc_html_e( 'Inserta el estado de consentimiento por defecto (denegado) antes de cargar cualquier etiqueta de Google, y lo actualiza cuando el usuario decide.', 'rgpd-cookie-consent' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th><label for="ga4_measurement_id"><?php esc_html_e( 'GA4 Measurement ID', 'rgpd-cookie-consent' ); ?></label></th>
					<td>
						<input type="text" class="regular-text" id="ga4_measurement_id" name="ga4_measurement_id" value="<?php echo esc_attr( $settings['ga4_measurement_id'] ); ?>" placeholder="G-XXXXXXXXXX">
						<p class="description"><?php esc_html_e( 'Opcional. Si lo indicas, el plugin cargará gtag.js automáticamente respetando el consentimiento.', 'rgpd-cookie-consent' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><label for="ads_conversion_id"><?php esc_html_e( 'Google Ads Conversion ID', 'rgpd-cookie-consent' ); ?></label></th>
					<td>
						<input type="text" class="regular-text" id="ads_conversion_id" name="ads_conversion_id" value="<?php echo esc_attr( $settings['ads_conversion_id'] ); ?>" placeholder="AW-XXXXXXXXX">
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Ads data redaction', 'rgpd-cookie-consent' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="ads_data_redaction" value="1" <?php checked( ! empty( $settings['ads_data_redaction'] ) ); ?>>
							<?php esc_html_e( 'Redactar datos de anuncios cuando no hay consentimiento de marketing (recomendado).', 'rgpd-cookie-consent' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'URL passthrough', 'rgpd-cookie-consent' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="url_passthrough" value="1" <?php checked( ! empty( $settings['url_passthrough'] ) ); ?>>
							<?php esc_html_e( 'Activar url_passthrough (útil si no puedes usar cookies de terceros pero necesitas medir conversiones).', 'rgpd-cookie-consent' ); ?>
						</label>
					</td>
				</tr>
			</table>
		</div>

		<div id="tab-behaviour" class="rgpdcc-tab-panel" style="display:none;">
			<table class="form-table">
				<tr>
					<th><?php esc_html_e( 'Registrar consentimientos', 'rgpd-cookie-consent' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="log_consents" value="1" <?php checked( ! empty( $settings['log_consents'] ) ); ?>>
							<?php esc_html_e( 'Guardar en base de datos cada consentimiento (recomendado para poder demostrar cumplimiento).', 'rgpd-cookie-consent' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th><label for="log_retention_days"><?php esc_html_e( 'Retención del registro (días)', 'rgpd-cookie-consent' ); ?></label></th>
					<td><input type="number" min="0" id="log_retention_days" name="log_retention_days" value="<?php echo esc_attr( $settings['log_retention_days'] ); ?>"> <span class="description"><?php esc_html_e( '0 = conservar indefinidamente.', 'rgpd-cookie-consent' ); ?></span></td>
				</tr>
				<tr>
					<th><label for="reconsent_days"><?php esc_html_e( 'Volver a pedir consentimiento cada (días)', 'rgpd-cookie-consent' ); ?></label></th>
					<td><input type="number" min="1" id="reconsent_days" name="reconsent_days" value="<?php echo esc_attr( $settings['reconsent_days'] ); ?>"></td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Bloquear scripts automáticamente', 'rgpd-cookie-consent' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="auto_block_scripts" value="1" <?php checked( ! empty( $settings['auto_block_scripts'] ) ); ?>>
							<?php esc_html_e( 'Activa el bloqueador de scripts marcados con data-rgpdcc-category hasta que se dé el consentimiento correspondiente.', 'rgpd-cookie-consent' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Respetar "Do Not Track"', 'rgpd-cookie-consent' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="respect_do_not_track" value="1" <?php checked( ! empty( $settings['respect_do_not_track'] ) ); ?>>
							<?php esc_html_e( 'Si el navegador envía la señal DNT, tratar todas las categorías opcionales como rechazadas por defecto.', 'rgpd-cookie-consent' ); ?>
						</label>
					</td>
				</tr>
			</table>
		</div>

		<?php submit_button( __( 'Guardar ajustes', 'rgpd-cookie-consent' ) ); ?>
	</form>
</div>

<script>
(function(){
	document.querySelectorAll('.rgpdcc-tabs a.nav-tab').forEach(function(tab){
		tab.addEventListener('click', function(e){
			e.preventDefault();
			document.querySelectorAll('.rgpdcc-tabs a.nav-tab').forEach(function(t){ t.classList.remove('nav-tab-active'); });
			document.querySelectorAll('.rgpdcc-tab-panel').forEach(function(p){ p.style.display = 'none'; });
			tab.classList.add('nav-tab-active');
			document.getElementById(tab.dataset.tab).style.display = 'block';
		});
	});
})();
</script>
