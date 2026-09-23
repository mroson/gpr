<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * @var array $data
 * @var int   $per_page
 * @var int   $paged
 */
$rows       = $data['rows'];
$total      = $data['total'];
$total_pages = (int) ceil( $total / $per_page );
?>
<div class="wrap rgpdcc-wrap">
	<h1><?php esc_html_e( 'Registro de consentimientos', 'rgpd-cookie-consent' ); ?></h1>
	<p><?php echo esc_html( sprintf( __( 'Total de registros: %d', 'rgpd-cookie-consent' ), $total ) ); ?></p>

	<table class="wp-list-table widefat fixed striped">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Fecha', 'rgpd-cookie-consent' ); ?></th>
				<th><?php esc_html_e( 'ID consentimiento', 'rgpd-cookie-consent' ); ?></th>
				<th><?php esc_html_e( 'Estado', 'rgpd-cookie-consent' ); ?></th>
				<th><?php esc_html_e( 'Categorías', 'rgpd-cookie-consent' ); ?></th>
				<th><?php esc_html_e( 'URL', 'rgpd-cookie-consent' ); ?></th>
				<th><?php esc_html_e( 'Usuario', 'rgpd-cookie-consent' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php if ( empty( $rows ) ) : ?>
				<tr><td colspan="6"><?php esc_html_e( 'Todavía no hay consentimientos registrados.', 'rgpd-cookie-consent' ); ?></td></tr>
			<?php else : ?>
				<?php foreach ( $rows as $row ) : ?>
					<?php
					$categories = json_decode( $row->categories, true );
					$cat_labels = array();
					if ( is_array( $categories ) ) {
						foreach ( $categories as $key => $accepted ) {
							if ( $accepted ) {
								$cat_labels[] = $key;
							}
						}
					}
					?>
					<tr>
						<td><?php echo esc_html( $row->created_at ); ?></td>
						<td><code><?php echo esc_html( $row->consent_id ); ?></code></td>
						<td><?php echo esc_html( $row->status ); ?></td>
						<td><?php echo esc_html( implode( ', ', $cat_labels ) ); ?></td>
						<td><?php echo esc_html( $row->url ); ?></td>
						<td><?php echo $row->user_id ? esc_html( $row->user_id ) : esc_html__( 'Invitado', 'rgpd-cookie-consent' ); ?></td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>

	<?php if ( $total_pages > 1 ) : ?>
		<div class="tablenav">
			<div class="tablenav-pages">
				<?php
				echo paginate_links(
					array(
						'base'      => add_query_arg( 'paged', '%#%' ),
						'format'    => '',
						'prev_text' => __( '&laquo;', 'rgpd-cookie-consent' ),
						'next_text' => __( '&raquo;', 'rgpd-cookie-consent' ),
						'total'     => $total_pages,
						'current'   => $paged,
					)
				);
				?>
			</div>
		</div>
	<?php endif; ?>
</div>
