<?php
/**
 * Guest Returns settings tab template.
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

$wps_rma_guest_return_settings = apply_filters( 'wps_rma_guest_return_settings_array', array() );
?>
<!-- Guest Returns settings form -->
<form action="" method="POST" class="wps-wrael-gen-section-form">
	<div class="wrael-secion-wrap">
		<?php
		$wps_rma_guest_return_html = $wrael_wps_rma_obj->wps_rma_plug_generate_html( $wps_rma_guest_return_settings );
		echo esc_html( $wps_rma_guest_return_html );
		wp_nonce_field( 'admin_save_data', 'wps_tabs_nonce' );
		?>
	</div>
</form>
<h6>
<?php esc_html_e( 'Shortcode: use [wps_rma_guest_return_form] on any page to embed the guest return request form.', 'woo-refund-and-exchange-lite' ); ?>
</h6>
<p style="margin-top:8px;">
<?php esc_html_e( 'Guests (non-logged-in customers) can enter their order number and billing email. A secure, one-time return link is then emailed to them.', 'woo-refund-and-exchange-lite' ); ?>
</p>
