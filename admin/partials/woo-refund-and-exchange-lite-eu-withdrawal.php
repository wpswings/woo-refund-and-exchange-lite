<?php
/**
 * EU Withdrawal settings tab template.
 *
 * @link  https://wpswings.com/
 * @since 1.0.0
 *
 * @package    woo-refund-and-exchange-lite
 * @subpackage woo-refund-and-exchange-lite/admin/partials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wrael_wps_rma_obj;

$wps_rma_eu_withdrawal_settings = apply_filters( 'wps_rma_eu_withdrawal_settings_array', array() );
$woo_eu_withdrawal_email_url    = admin_url( 'admin.php?page=wc-settings&tab=email&section=wps_rma_eu_withdrawal_email' );

// #211: Warn when feature is enabled but no form page has been selected.
if ( 'on' === get_option( 'wps_rma_eu_withdrawal_enable' ) && empty( get_option( 'wps_rma_eu_withdrawal_page_id' ) ) ) {
	echo '<div class="notice notice-warning is-dismissible"><p><strong>' . esc_html__( 'EU Withdrawal is enabled but no form page has been selected.', 'woo-refund-and-exchange-lite' ) . '</strong> ' . esc_html__( 'Create a page with the [wps_rma_eu_withdrawal_form] shortcode and select it in the "Withdrawal Form Page" setting below.', 'woo-refund-and-exchange-lite' ) . '</p></div>';
}
?>
<!-- EU Withdrawal settings form -->
<form action="" method="POST" class="wps-wrael-gen-section-form">
	<div class="wrael-secion-wrap">
		<?php
		$wps_rma_eu_withdrawal_html = $wrael_wps_rma_obj->wps_rma_plug_generate_html( $wps_rma_eu_withdrawal_settings );
		echo $wps_rma_eu_withdrawal_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- already escaped field-by-field inside wps_rma_plug_generate_html
		wp_nonce_field( 'admin_save_data', 'wps_tabs_nonce' );
		?>
	</div>
</form>
<h6>
<?php
/* translators: %s: link */
printf(
	esc_html__( 'Configure EU Withdrawal acknowledgement email %s.', 'woo-refund-and-exchange-lite' ),
	'<a href="' . esc_url( $woo_eu_withdrawal_email_url ) . '">' . esc_html__( 'Click Here', 'woo-refund-and-exchange-lite' ) . '</a>'
);
?>
</h6>
<h6>
<?php esc_html_e( 'Shortcode: use [wps_rma_eu_withdrawal_form] on any page to embed the EU withdrawal request form.', 'woo-refund-and-exchange-lite' ); ?>
</h6>

<?php
// #203: Show recent EU withdrawal requests submitted by customers.
$wps_rma_withdrawal_orders = wc_get_orders(
	array(
		'meta_key'     => 'wps_rma_eu_withdrawal_log', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'meta_compare' => 'EXISTS',
		'limit'        => 50,
		'orderby'      => 'date',
		'order'        => 'DESC',
		'return'       => 'ids',
	)
);
if ( ! empty( $wps_rma_withdrawal_orders ) ) :
?>
<hr>
<h3><?php esc_html_e( 'Recent EU Withdrawal Requests', 'woo-refund-and-exchange-lite' ); ?></h3>
<table class="wp-list-table widefat fixed striped" style="max-width:900px;">
	<thead>
		<tr>
			<th><?php esc_html_e( 'Order', 'woo-refund-and-exchange-lite' ); ?></th>
			<th><?php esc_html_e( 'Customer Email', 'woo-refund-and-exchange-lite' ); ?></th>
			<th><?php esc_html_e( 'Date Submitted', 'woo-refund-and-exchange-lite' ); ?></th>
			<th><?php esc_html_e( 'Status', 'woo-refund-and-exchange-lite' ); ?></th>
			<th><?php esc_html_e( 'Items', 'woo-refund-and-exchange-lite' ); ?></th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ( $wps_rma_withdrawal_orders as $wps_rma_oid ) :
			$wps_rma_order = wc_get_order( $wps_rma_oid );
			if ( ! $wps_rma_order ) { continue; }
			$wps_rma_logs = wps_rma_get_meta_data( $wps_rma_oid, 'wps_rma_eu_withdrawal_log', true );
			if ( ! is_array( $wps_rma_logs ) ) { continue; }
			foreach ( $wps_rma_logs as $wps_rma_log ) :
				$wps_rma_ts = isset( $wps_rma_log['timestamp'] ) ? (int) $wps_rma_log['timestamp'] : 0;
				$wps_rma_item_ids = isset( $wps_rma_log['items'] ) ? (array) $wps_rma_log['items'] : array();
				$wps_rma_item_names = array();
				foreach ( $wps_rma_order->get_items() as $wps_item_id => $wps_item ) {
					if ( in_array( $wps_item_id, $wps_rma_item_ids, false ) ) { // phpcs:ignore WordPress.PHP.StrictInArray
						$wps_rma_item_names[] = $wps_item->get_name();
					}
				}
				?>
				<tr>
					<td><a href="<?php echo esc_url( get_edit_post_link( $wps_rma_oid ) ?: admin_url( 'post.php?post=' . $wps_rma_oid . '&action=edit' ) ); ?>">#<?php echo esc_html( $wps_rma_order->get_order_number() ); ?></a></td>
					<td><?php echo esc_html( isset( $wps_rma_log['billing_email'] ) ? $wps_rma_log['billing_email'] : $wps_rma_order->get_billing_email() ); ?></td>
					<td><?php echo $wps_rma_ts ? esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $wps_rma_ts ) ) : '—'; ?></td>
					<td><?php echo esc_html( ucfirst( isset( $wps_rma_log['status'] ) ? $wps_rma_log['status'] : '' ) ); ?></td>
					<td><?php echo esc_html( ! empty( $wps_rma_item_names ) ? implode( ', ', $wps_rma_item_names ) : '—' ); ?></td>
				</tr>
			<?php endforeach; ?>
		<?php endforeach; ?>
	</tbody>
</table>
<?php endif; ?>
