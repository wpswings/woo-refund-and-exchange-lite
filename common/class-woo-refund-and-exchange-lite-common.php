<?php
/**
 * The common functionality of the plugin.
 *
 * @link       https://wpswings.com/
 * @since      1.0.0
 *
 * @package    woo-refund-and-exchange-lite
 * @subpackage woo-refund-and-exchange-lite/common
 */

/**
 * The common functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the common stylesheet and JavaScript.
 * namespace woo_refund_and_exchange_lite_common.
 *
 * @package    woo-refund-and-exchange-lite
 * @subpackage woo-refund-and-exchange-lite/common
 */
class Woo_Refund_And_Exchange_Lite_Common {
	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since   1.0.0
	 * @var     string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string $plugin_name       The name of the plugin.
	 * @param      string $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the common side of the site.
	 *
	 * @since    1.0.0
	 */
	public function wrael_common_enqueue_styles() {
		if ( function_exists( 'wps_rma_css_and_js_load_page' ) && wps_rma_css_and_js_load_page() ) {
			wp_enqueue_style( $this->plugin_name . 'common', WOO_REFUND_AND_EXCHANGE_LITE_DIR_URL . 'common/css/woo-refund-and-exchange-lite-common.css', array(), $this->version, 'all' );
		}
	}

	/**
	 * Register the JavaScript for the common side of the site.
	 *
	 * @since    1.0.0
	 */
	public function wrael_common_enqueue_scripts() {
		if ( ( function_exists( 'wps_rma_css_and_js_load_page' ) && wps_rma_css_and_js_load_page() ) || ( function_exists( 'get_current_screen' ) && ! empty( get_current_screen() ) && ( 'shop_order' === get_current_screen()->id || 'woocommerce_page_wc-orders' === get_current_screen()->id ) ) ) {
			$pro_active = wps_rma_pro_active();
			if ( get_current_user_id() > 0 ) {
				$myaccount_page     = get_option( 'woocommerce_myaccount_page_id' );
				$myaccount_page_url = get_permalink( $myaccount_page );
			} else {
				$myaccount_page     = get_option( 'woocommerce_myaccount_page_id' );
				$myaccount_page_url = get_permalink( $myaccount_page );
			}
			wp_register_script( $this->plugin_name . 'common', WOO_REFUND_AND_EXCHANGE_LITE_DIR_URL . 'common/js/woo-refund-and-exchange-lite-common.js', array( 'jquery' ), $this->version, false );
			wp_localize_script(
				$this->plugin_name . 'common',
				'wrael_common_param',
				array(
					'ajaxurl'                   => admin_url( 'admin-ajax.php' ),
					'wps_rma_nonce'             => wp_create_nonce( 'wps_rma_ajax_security' ),
					'return_subject_msg'        => esc_html__( 'Please Enter Refund Subject.', 'woo-refund-and-exchange-lite' ),
					'return_reason_msg'         => esc_html__( 'Please Enter Refund Reason.', 'woo-refund-and-exchange-lite' ),
					'return_subject_reason_msg' => esc_html__( 'Please Enter Refund Subject and Refund Reason.', 'woo-refund-and-exchange-lite' ),
					'return_select_product'     => esc_html__( 'Please Select Product to refund.', 'woo-refund-and-exchange-lite' ),
					'check_pro_active'          => esc_html( $pro_active ),
					'message_sent'              => esc_html__( 'The message has been sent successfully', 'woo-refund-and-exchange-lite' ),
					'message_empty'             => esc_html__( 'Please Enter a Message.', 'woo-refund-and-exchange-lite' ),
					'myaccount_url'             => esc_attr( $myaccount_page_url ),
					'refund_form_attachment'    => get_option( 'wps_rma_refund_attachment' ),
					'refund_form_attachment_mandatory' => get_option( 'wps_rma_refund_attachment_mandatory' ),
					'return_attachment_msg'     => esc_html__( 'Please attach a file to submit your refund request.', 'woo-refund-and-exchange-lite' ),
					'order_msg_attachment'      => get_option( 'wps_rma_general_enable_om_attachment' ),
					'file_not_supported'        => esc_html__( 'Attached File type is not supported', 'woo-refund-and-exchange-lite' ),
					'qty_error'                 => esc_html__( 'Selected product must have the quantity', 'woo-refund-and-exchange-lite' ),
					'return_cancellation_alert' => esc_html__( 'Are you sure you want to cancel this return request?', 'woo-refund-and-exchange-lite' ),
					'correct_quantity'          => esc_html__( 'Please Enter Correct Quantity.', 'woo-refund-and-exchange-lite' ),
				)
			);
			wp_enqueue_script( $this->plugin_name . 'common' );
		}
		$wps_rma_view_order_msg_page_id = get_option( 'wps_rma_view_order_msg_page_id', true );

		if ( is_page( $wps_rma_view_order_msg_page_id ) || ( function_exists( 'get_current_screen' ) && ! empty( get_current_screen() ) && ( 'woocommerce_page_wc-orders' === get_current_screen()->id || 'shop_order' === get_current_screen()->id ) ) ) {
			$script_path       = WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'build/index.js';
			$script_asset_path = WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'build/index.asset.php';
			$script_asset      = file_exists( $script_asset_path )
			? require $script_asset_path
			: array(
				'dependencies' => array(
					'wp-hooks',
					'wp-element',
					'wp-i18n',
					'wc-components',
				),
				'version'      => filemtime( $script_path ),
			);
			$script_url        = WOO_REFUND_AND_EXCHANGE_LITE_DIR_URL . 'build/index.js';

			wp_register_script(
				'wps_rma_react_object',
				$script_url,
				$script_asset['dependencies'],
				$script_asset['version'],
				true
			);
			wp_enqueue_script( 'wps_rma_react_object' );
			wp_localize_script(
				'wps_rma_react_object',
				'wps_rma_react_object',
				array(
					'ajaxurl'            => admin_url( 'admin-ajax.php' ),
					'wps_rma_react_nonce' => wp_create_nonce( 'ajax-nonce' ),
					'upload_attach' => get_option( 'wps_rma_general_enable_om_attachment', 'no' ),
					'upload_attach_mandatory' => get_option( 'wps_rma_general_om_attachment_mandatory', 'no' ),
					'wps_rma_enable_sms_notification' => get_option( 'wps_rma_enable_sms_notification' ),
					'wps_rma_enable_sms_notification_for_customer' => get_option( 'wps_rma_enable_sms_notification_for_customer' ),
					'reload_image' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_URL . 'public/images/reload-icon.png',
					'attachment_url' => get_home_url() . '/wp-content/attachment/',
					'is_admin'   => is_admin() ? 'shop_manager' : 'customer',
					'shop_manager' => esc_attr__( 'Shop Manager', 'woo-refund-and-exchange-lite' ),
					'customer' => esc_attr__( 'Customer', 'woo-refund-and-exchange-lite' ),
					'textare_placeholder' => esc_attr__( 'Write a message you want to send', 'woo-refund-and-exchange-lite' ),
					'attach_note' => esc_attr__( 'Only PNG, JPG, JPEG, MP4, and WEBM files are supported', 'woo-refund-and-exchange-lite' ),
					'sms_label' => esc_attr__( 'Receive updates over SMS', 'woo-refund-and-exchange-lite' ),
					'sms_example' => esc_attr__( 'Phone number with country code. Ex: 1XXXXXXX987 ("+" not allowed)', 'woo-refund-and-exchange-lite' ),
					'my_account_order_url' => wc_get_account_endpoint_url( 'orders' ),
					'back' => esc_attr__( 'Back', 'woo-refund-and-exchange-lite' ),
				)
			);

			// Save button for the customer "Receive updates over SMS" field.
			if ( ! is_admin() && 'on' === get_option( 'wps_rma_enable_sms_notification' ) && 'on' === get_option( 'wps_rma_enable_sms_notification_for_customer' ) ) {
				$sms_contact_js = 'common/js/wps-rma-order-msg-sms-contact.js';
				wp_enqueue_script( 'wps-rma-order-msg-sms-contact', WOO_REFUND_AND_EXCHANGE_LITE_DIR_URL . $sms_contact_js, array( 'wps_rma_react_object' ), filemtime( WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . $sms_contact_js ), true );
				wp_localize_script(
					'wps-rma-order-msg-sms-contact',
					'wps_rma_sms_contact_object',
					array(
						'ajaxurl'      => admin_url( 'admin-ajax.php' ),
						'nonce'        => wp_create_nonce( 'ajax-nonce' ),
						'save_label'   => esc_html__( 'Save Number', 'woo-refund-and-exchange-lite' ),
						'saving_label' => esc_html__( 'Saving...', 'woo-refund-and-exchange-lite' ),
						'error_label'  => esc_html__( 'Could not save the number. Please try again.', 'woo-refund-and-exchange-lite' ),
					)
				);
				wp_register_style( 'wps-rma-order-msg-sms-contact', false, array(), WOO_REFUND_AND_EXCHANGE_LITE_VERSION );
				wp_enqueue_style( 'wps-rma-order-msg-sms-contact' );
				wp_add_inline_style(
					'wps-rma-order-msg-sms-contact',
					'.wps_rma_sms_contact_save{display:flex;flex-direction:column;align-items:center;gap:6px;margin-top:10px}' .
					'.wps_rma_sms_contact_save__btn{background:#00b884;color:#fff;border:0;border-radius:5px;padding:8px 18px;font-size:14px;cursor:pointer}' .
					'.wps_rma_sms_contact_save__btn:disabled{opacity:.6;cursor:default}' .
					'.wps_rma_sms_contact_save__status{font-size:12px}' .
					'.wps_rma_sms_contact_save__status.is-success{color:#008a5e}' .
					'.wps_rma_sms_contact_save__status.is-error{color:#d63638}'
				);
			}
		}
	}

	/**
	 * Add the email classes.
	 *
	 * @param array $email_classes email classes.
	 */
	public function wps_rma_woocommerce_emails( $email_classes ) {
		// include our order message email class.
		require_once WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'emails/class-wps-rma-order-messages-email.php';
		require_once WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'emails/class-wps-rma-refund-request-email.php';
		require_once WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'emails/class-wps-rma-refund-request-accept-email.php';
		require_once WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'emails/class-wps-rma-refund-request-cancel-email.php';
		require_once WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'emails/class-wps-rma-sla-alert-email.php';
		require_once WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'emails/class-wps-rma-refund-user-restriction-email.php';
		// WPS-8378: EU Withdrawal acknowledgement email.
		require_once WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'emails/class-wps-rma-eu-withdrawal-email.php';
		// WPS-8379: Guest return magic-link email.
		require_once WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'emails/class-wps-rma-guest-return-link-email.php';
		// add the email class to the list of email classes that WooCommerce loads.

		$email_classes['wps_rma_order_messages_email']          = new Wps_Rma_Order_Messages_Email();
		$email_classes['wps_rma_refund_request_email']          = new Wps_Rma_Refund_Request_Email();
		$email_classes['wps_rma_refund_request_accept_email']   = new Wps_Rma_Refund_Request_Accept_Email();
		$email_classes['wps_rma_refund_request_cancel_email']   = new Wps_Rma_Refund_Request_Cancel_Email();
		$email_classes['wps_rma_sla_alert_email']               = new Wps_Rma_Sla_Alert_Email();
		$email_classes['wps_rma_refund_user_restriction_email'] = new Wps_Rma_Refund_User_Restriction_Email();
		$email_classes['wps_rma_eu_withdrawal_email']           = new Wps_Rma_Eu_Withdrawal_Email();
		$email_classes['wps_rma_guest_return_link_email']       = new Wps_Rma_Guest_Return_Link_Email();
		return $email_classes;
	}

	/**
	 * Send customer acknowledgement and admin notification emails after a
	 * successful EU withdrawal submission.
	 *
	 * @param int   $order_id  WooCommerce order ID.
	 * @param array $log_entry Audit log entry for this submission.
	 */
	public function wps_rma_eu_withdrawal_send_emails( $order_id, $log_entry ) {
		$email_classes = WC()->mailer()->get_emails();

		// Customer acknowledgement.
		if ( isset( $email_classes['wps_rma_eu_withdrawal_email'] ) ) {
			$email_classes['wps_rma_eu_withdrawal_email']->trigger( $order_id, $log_entry );
		}

		// Admin notification (plain email).
		$admin_email = get_option( 'wps_rma_eu_withdrawal_admin_email', get_option( 'admin_email' ) );
		if ( ! empty( $admin_email ) ) {
			$order   = wc_get_order( $order_id );
			$subject = sprintf(
				/* translators: %s: order number */
				esc_html__( '[%s] EU Withdrawal Request Submitted – Order #%s', 'woo-refund-and-exchange-lite' ),
				get_bloginfo( 'name' ),
				$order ? $order->get_order_number() : $order_id
			);
			$message = sprintf(
				/* translators: 1: order number, 2: customer email, 3: date */
				esc_html__( "A customer has submitted an EU withdrawal request.\n\nOrder: #%1\$s\nCustomer email: %2\$s\nDate: %3\$s\n\nPlease review the request in the WooCommerce order.", 'woo-refund-and-exchange-lite' ),
				$order ? $order->get_order_number() : $order_id,
				isset( $log_entry['billing_email'] ) ? $log_entry['billing_email'] : '',
				date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), isset( $log_entry['timestamp'] ) ? $log_entry['timestamp'] : time() )
			);
			wp_mail( sanitize_email( $admin_email ), $subject, $message );
		}
	}


	// -------------------------------------------------------------------------
	// WPS-8379: Guest Returns — send magic-link email
	// -------------------------------------------------------------------------

	/**
	 * Send the return magic-link email to the customer.
	 *
	 * Hooked to 'wps_rma_guest_return_send_link'.
	 *
	 * @param int    $order_id    WooCommerce order ID.
	 * @param string $return_link Tokenised return link URL.
	 */
	public function wps_rma_guest_return_send_link( $order_id, $return_link ) {
		$email_classes = WC()->mailer()->get_emails();
		if ( isset( $email_classes['wps_rma_guest_return_link_email'] ) ) {
			$email_classes['wps_rma_guest_return_link_email']->trigger( $order_id, $return_link );
		}
	}

		/**
	 * Notify a customer by email when their email is added to, or removed
	 * from, the refund fraud-prevention block list — only when both the
	 * block feature and the notification setting are enabled.
	 *
	 * @param mixed $old_value Previous value of 'wps_rma_refund_disable_specific_users'.
	 * @param mixed $new_value New value of 'wps_rma_refund_disable_specific_users'.
	 */
	public function wps_rma_refund_block_user_notify( $old_value, $new_value ) {
		if ( 'on' !== get_option( 'wps_rma_refund_block_user_notify_mail' ) || 'on' !== get_option( 'wps_rma_disable_refund_specific_user' ) ) {
			return;
		}

		$old_value = is_array( $old_value ) ? $old_value : array();
		$new_value = is_array( $new_value ) ? $new_value : array();

		$newly_blocked   = array_diff( $new_value, $old_value );
		$newly_unblocked = array_diff( $old_value, $new_value );

		if ( ! $newly_blocked && ! $newly_unblocked ) {
			return;
		}

		$email_classes = WC()->mailer()->get_emails();
		if ( ! isset( $email_classes['wps_rma_refund_user_restriction_email'] ) ) {
			return;
		}

		foreach ( $newly_blocked as $user_email ) {
			$email_classes['wps_rma_refund_user_restriction_email']->trigger( $user_email, 'blocked' );
		}
		foreach ( $newly_unblocked as $user_email ) {
			$email_classes['wps_rma_refund_user_restriction_email']->trigger( $user_email, 'unblocked' );
		}
	}

	/**
	 * Handle the case where the block-list option is created for the very
	 * first time (WordPress fires `add_option_...` instead of
	 * `update_option_...` when the option previously did not exist).
	 *
	 * @param string $option Option name.
	 * @param mixed  $value  New value.
	 */
	public function wps_rma_refund_block_user_notify_added( $option, $value ) {
		$this->wps_rma_refund_block_user_notify( array(), $value );
	}

	/**
	 * This function is to save return request Attachment
	 */
	public function wps_rma_order_return_attach_files() {
		check_ajax_referer( 'wps_rma_ajax_security', 'security_check' );

		global $wp_filesystem;

		if ( ! function_exists( 'WP_Filesystem' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}
		WP_Filesystem();

		if ( isset( $_FILES['wps_rma_return_request_files'] ) && isset( $_FILES['wps_rma_return_request_files']['tmp_name'] ) && isset( $_FILES['wps_rma_return_request_files']['name'] ) ) {
			$filename = array();
			$order_id  = isset( $_POST['wps_rma_return_request_order'] ) ? sanitize_text_field( wp_unslash( $_POST['wps_rma_return_request_order'] ) ) : '';
			$order_key = isset( $_POST['order_key'] ) ? sanitize_text_field( wp_unslash( $_POST['order_key'] ) ) : '';

			$order = wc_get_order( $order_id );
			if ( $order ) {
				$user_id = $order->get_user_id();

				$user              = wp_get_current_user();
				$allowed_roles     = array( 'editor', 'administrator', 'shop_manager' );
				// Guest orders (user_id 0) are authorized via the order key instead of user identity.
				if ( ( 0 === $user_id && $order->get_order_key() && hash_equals( $order->get_order_key(), $order_key ) ) || ( $user_id > 0 && get_current_user_id() === $user_id ) || array_intersect( $allowed_roles, $user->roles ) ) {
					$count    = count( $_FILES['wps_rma_return_request_files']['tmp_name'] );
					for ( $i = 0; $i < $count; $i++ ) {
						if ( isset( $_FILES['wps_rma_return_request_files']['tmp_name'][ $i ] ) && isset( $_FILES['wps_rma_return_request_files']['name'][ $i ] ) ) {
							$directory = ABSPATH . 'wp-content/attachment';
							if ( ! file_exists( $directory ) ) {
								wp_mkdir_p( $directory, 0755, true );
							}

							$file_format = strtolower( pathinfo( sanitize_file_name( $_FILES['wps_rma_return_request_files']['name'][ $i ] ), PATHINFO_EXTENSION ) );

							$file_name = wps_rma_generate_random_filename( $file_format );

							// File extensions matching the MIME types accepted by the request form JS.
							$allowed_types = wps_rma_allowed_attachment_extensions();

							$source_path = sanitize_text_field( wp_unslash( $_FILES['wps_rma_return_request_files']['tmp_name'][ $i ] ) );
							if ( in_array( $file_format, $allowed_types, true ) && wps_rma_is_valid_attachment_file( $source_path, sanitize_file_name( $_FILES['wps_rma_return_request_files']['name'][ $i ] ) ) ) {
								$target_path = $directory . '/' . sanitize_file_name( $file_name );
								if ( $wp_filesystem->move( $source_path, $target_path, true ) ) {
									wps_rma_set_attachment_file_permissions( $target_path );
									$filename[] = $file_name;
								}
							}
						}
					}

					if ( ! empty( $filename ) ) {
						$request_files = wps_rma_get_meta_data( $order_id, 'wps_rma_return_attachment', true );

						$pending = true;
						if ( isset( $request_files ) && ! empty( $request_files ) ) {
							foreach ( $request_files as $date => $request_file ) {
								if ( 'pending' === $request_file['status'] ) {
									unset( $request_files[ $date ][0] );
									$request_files[ $date ]['files']  = $filename;
									$request_files[ $date ]['status'] = 'pending';
									$pending                          = false;
									break;
								}
							}
						}

						if ( $pending ) {
							$request_files                    = array();
							$date                             = gmdate( 'd-m-Y' );
							$request_files[ $date ]['files']  = $filename;
							$request_files[ $date ]['status'] = 'pending';
						}

						wps_rma_update_meta_data( $order_id, 'wps_rma_return_attachment', $request_files );
					}
				}
			}
			echo 'success';
		}
		wp_die();
	}

	// =========================================================================
	// WPS-8386: Spam protection helpers
	// =========================================================================

	/**
	 * Check whether spam protection is globally enabled.
	 *
	 * @return bool
	 */
	private function wps_rma_spam_enabled() {
		return 'on' === get_option( 'wps_rma_spam_protection_enable', 'on' );
	}

	/**
	 * Check the honeypot field.  Returns false (spam) when the field is non-empty.
	 *
	 * @param string $hp Posted honeypot value ('' when the field was not posted).
	 * @return bool True = clean, false = spam.
	 */
	private function wps_rma_spam_check_honeypot( $hp ) {
		return '' === (string) $hp;
	}

	/**
	 * Enforce per-IP rate limiting via transients.
	 * Returns false when the caller is over the limit.
	 *
	 * @param string $action Unique key suffix distinguishing form types.
	 * @return bool True = within limit, false = exceeded.
	 */
	private function wps_rma_spam_check_rate_limit( $action = 'submit' ) {
		$limit = max( 1, (int) get_option( 'wps_rma_spam_rate_limit', 10 ) );
		$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$key   = 'wps_rma_rl_' . substr( md5( $ip . '_' . $action ), 0, 20 );
		$count = (int) get_transient( $key );
		if ( $count >= $limit ) {
			return false;
		}
		set_transient( $key, $count + 1, HOUR_IN_SECONDS );
		return true;
	}

	/**
	 * Verify a Cloudflare Turnstile token.
	 * Returns true when Turnstile is not configured (opt-in).
	 *
	 * @param string $token Posted cf-turnstile-response value.
	 * @return bool
	 */
	private function wps_rma_spam_verify_turnstile( $token ) {
		$secret = get_option( 'wps_rma_turnstile_secret_key', '' );
		if ( empty( $secret ) ) {
			return true; // Turnstile not configured — skip.
		}
		if ( '' === $token ) {
			return false;
		}
		$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$response = wp_remote_post(
			'https://challenges.cloudflare.com/turnstile/v0/siteverify',
			array(
				'timeout' => 10,
				'body'    => array(
					'secret'   => $secret,
					'response' => $token,
					'remoteip' => $ip,
				),
			)
		);
		if ( is_wp_error( $response ) ) {
			return false;
		}
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		return ! empty( $body['success'] );
	}

	/**
	 * Run all spam checks in sequence.
	 * Returns a WP_Error on failure (with a human-readable message) or true on pass.
	 *
	 * @param string $rate_key         Unique suffix for the rate-limit transient key.
	 * @param bool   $check_turnstile  Whether the form renders the Turnstile widget.
	 * @return true|\WP_Error
	 */
	private function wps_rma_run_spam_checks( $rate_key = 'submit', $check_turnstile = true ) {
		// Callers already verified this nonce; checking it here keeps the posted spam fields behind it.
		if ( ! check_ajax_referer( 'wps_rma_ajax_security', 'security_check', false ) ) {
			return new \WP_Error( 'wps_rma_spam_nonce', esc_html__( 'Your session has expired. Please reload the page and try again.', 'woo-refund-and-exchange-lite' ) );
		}
		if ( ! $this->wps_rma_spam_enabled() ) {
			return true;
		}
		$hp    = isset( $_POST['wps_rma_hp'] ) ? sanitize_text_field( wp_unslash( $_POST['wps_rma_hp'] ) ) : '';
		$token = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : '';
		if ( ! $this->wps_rma_spam_check_honeypot( $hp ) ) {
			return new \WP_Error( 'wps_rma_spam_honeypot', esc_html__( 'Spam detected. Please try again.', 'woo-refund-and-exchange-lite' ) );
		}
		if ( ! $this->wps_rma_spam_check_rate_limit( $rate_key ) ) {
			return new \WP_Error( 'wps_rma_spam_rate_limit', esc_html__( 'Too many requests. Please wait before submitting again.', 'woo-refund-and-exchange-lite' ) );
		}
		if ( $check_turnstile && ! $this->wps_rma_spam_verify_turnstile( $token ) ) {
			return new \WP_Error( 'wps_rma_spam_turnstile', esc_html__( 'Security challenge failed. Please complete the CAPTCHA.', 'woo-refund-and-exchange-lite' ) );
		}
		return true;
	}

	// =========================================================================
	// End spam protection helpers
	// =========================================================================

	/**
	 * Record the delivery date automatically when an order is marked Completed (#204).
	 * A date already set manually in the order meta box is kept.
	 *
	 * @param int      $order_id Order ID.
	 * @param WC_Order $order    Order object.
	 */
	public function wps_rma_record_delivery_date_on_complete( $order_id, $order = null ) {
		if ( 'on' !== get_option( 'wps_rma_eu_withdrawal_enable' ) ) {
			return;
		}
		if ( ! $order instanceof \WC_Order ) {
			$order = wc_get_order( $order_id );
		}
		if ( ! $order instanceof \WC_Order ) {
			return;
		}
		if ( (int) $order->get_meta( 'wps_rma_delivery_date', true ) > 0 ) {
			return;
		}
		$order->update_meta_data( 'wps_rma_delivery_date', time() );
		// Persist only the meta so no further order save hooks are triggered.
		$order->save_meta_data();
	}

	/**
	 * This function is to save return request.
	 */
	public function wps_rma_save_return_request() {

		$check_ajax = check_ajax_referer( 'wps_rma_ajax_security', 'security_check' );
		if ( $check_ajax && current_user_can( 'wps-rma-refund-request' ) ) {

			// WPS-8386: Spam protection.
			$spam_result = $this->wps_rma_run_spam_checks( 'return_request' );
			if ( is_wp_error( $spam_result ) ) {
				echo wp_json_encode( array( 'flag' => false, 'msg' => $spam_result->get_error_message() ) );
				wp_die();
			}

			$order_id  = isset( $_POST['orderid'] ) ? sanitize_text_field( wp_unslash( $_POST['orderid'] ) ) : '';
			$order_key = isset( $_POST['order_key'] ) ? sanitize_text_field( wp_unslash( $_POST['order_key'] ) ) : '';

			$order = wc_get_order( $order_id );
			if ( $order ) {
				$user_id = $order->get_user_id();
				// Check if the user ID is not the current user or if not an admin, security purpose.
				$user              = wp_get_current_user();
				$allowed_roles     = array( 'administrator', 'shop_manager' );
				// Guest orders (user_id 0) are authorized via the order key instead of user identity.
				if ( ( 0 === $user_id && $order->get_order_key() && hash_equals( $order->get_order_key(), $order_key ) ) || ( $user_id > 0 && get_current_user_id() === $user_id ) || array_intersect( $allowed_roles, $user->roles ) ) {
					if ( 'on' === get_option( 'wps_rma_refund_attachment' ) && 'on' === get_option( 'wps_rma_refund_attachment_mandatory' ) && empty( wps_rma_get_meta_data( $order_id, 'wps_rma_return_attachment', true ) ) ) {
						$response = array(
							'flag' => false,
							'msg'  => esc_html__( 'Please attach a file to submit your refund request.', 'woo-refund-and-exchange-lite' ),
						);
						echo wp_json_encode( $response );
						wp_die();
					}
					$bank_details  = get_option( 'wps_rma_refund_manually_de', false );
					if ( 'on' === $bank_details && ! empty( $_POST['bankdetails'] ) ) {
						wps_rma_update_meta_data( $order_id, 'wps_rma_bank_details', sanitize_text_field( wp_unslash( $_POST['bankdetails'] ) ) );
					}
					$refund_method = isset( $_POST['refund_method'] ) ? sanitize_text_field( wp_unslash( $_POST['refund_method'] ) ) : '';
					if ( wps_rma_pro_active() && function_exists( 'wps_rma_is_wallet_enable' ) && wps_rma_is_wallet_enable() && function_exists( 'wps_rma_is_choose_method_enable' ) && ! wps_rma_is_choose_method_enable() ) {
						$is_terrawallet = wps_rma_is_terra_wallet_enable() && wps_rma_is_terrawallet_plugin_activated();
						if ( $is_terrawallet ) {
							$refund_method = 'terrawallet';
						} else {
							$refund_method = 'wallet_method';
						}
					}
					$checked_all = isset( $_POST['all_product_checked'] ) ? sanitize_text_field( wp_unslash( $_POST['all_product_checked'] ) ) : '';
					if ( 1 == $checked_all ) {
						wps_rma_update_meta_data( $order_id, 'wps_wrna_all_product_checked', $checked_all );
					}
					$wps_rma_customer_contact_refund = isset( $_POST['wps_rma_customer_contact_refund'] ) ? sanitize_text_field( wp_unslash( $_POST['wps_rma_customer_contact_refund'] ) ) : '';
					if ( $wps_rma_customer_contact_refund ) {
						wps_rma_update_meta_data( $order_id, 'wps_rma_customer_contact_refund', $wps_rma_customer_contact_refund );
					}
					// Prepare the request data using the item id and qty, added for the securiy concern.
					$return_data = $_POST;
					$wps_rma_check_tax      = get_option( 'refund_wps_rma_tax_handling' );
					if ( isset( $_POST['products'] ) ) {
						$item_ids = $return_data['products'];
						unset( $return_data['products'] );
						foreach ( $order->get_items() as $item_id => $item ) {
							foreach ( $item_ids as $index => $item_data ) {
								if ( isset( $item_data['item_id'] ) && $item_id === (int) $item_data['item_id'] ) {
									$coupon_discount = get_option( 'wps_rma_refund_deduct_coupon', 'no' );
									if ( 'on' === $coupon_discount ) {
										$item_price_inc_tax = $item->get_total() + $item->get_total_tax();
										$item_price_exc_tax = $item->get_total();
										$item_price = $item->get_total();
									} else {
										$item_price_inc_tax = $item->get_subtotal() + $item->get_subtotal_tax();
										$item_price_exc_tax = $item->get_subtotal();
										$item_price = $item->get_subtotal();
									}
									if ( 'wps_rma_inlcude_tax' === $wps_rma_check_tax ) {
										$item_price = $item_price_inc_tax;
									} elseif ( 'wps_rma_exclude_tax' === $wps_rma_check_tax ) {
										$item_price = $item_price_exc_tax;
									}
									$qty = $item_ids[ $index ]['qty'];

									$return_data['products'][] = array(
										'item_id' => $item_id,
										'product_id' => $item->get_product_id(),
										'variation_id' => $item->get_variation_id(),
										'qty' => $qty,
										'price' => $item_price / $item->get_quantity(),
									);
								}
							}
						}
					}
					$shipping_price = 0;
					$wps_rma_allow_refund_shipping_charge = get_option( 'wps_rma_allow_refund_shipping_charge' );
					if ( $checked_all && 'on' == $wps_rma_allow_refund_shipping_charge ) {
						$shipping_price = $order->get_shipping_total();
						if ( 'wps_rma_inlcude_tax' === $wps_rma_check_tax ) {
							$shipping_price += $order->get_shipping_tax();
						}
					}
					
					$return_data['shipping_price'] = $shipping_price;
					$return_data['refund_method'] = $refund_method;
					do_action( 'wps_rma_return_request_data', $return_data, $order_id );
					$response = wps_rma_save_return_request_callback( $order_id, $refund_method, $return_data );
					if ( true == $response['flag'] ) {
						do_action( 'wps_rma_do_shiprocket_integration', $order_id, $return_data );

						// save refund request count for user.
						$wps_rma_disable_refund_user_count = get_option( 'wps_rma_disable_refund_user_count' );
						$wps_rma_user_refund_request_count = get_user_meta( $user_id, 'wps_rma_user_refund_request_count', true );
						if( 'on' == $wps_rma_disable_refund_user_count ){
							$wps_rma_user_refund_request_count = (int)$wps_rma_user_refund_request_count + 1;
							update_user_meta( $user_id, 'wps_rma_user_refund_request_count', $wps_rma_user_refund_request_count );
						}
						// save refund request count for user.
					}
				}
			}
			echo wp_json_encode( $response );
			wp_die();
		}
	}

	/**
	 * This function is to add custom order status for return
	 */
	public function wps_rma_register_custom_order_status() {

		register_post_status(
			'wc-return-requested',
			array(
				'label'                     => 'Refund Requested',
				'public'                    => true,
				'exclude_from_search'       => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true, /* translators: %s: search term */
				'label_count'               => _n_noop( 'Refund Requested <span class="count">(%s)</span>', 'Refund Requested <span class="count">(%s)</span>', 'woo-refund-and-exchange-lite' ),
			)
		);
		register_post_status(
			'wc-return-approved',
			array(
				'label'                     => 'Refund Approved',
				'public'                    => true,
				'exclude_from_search'       => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true, /* translators: %s: search term */
				'label_count'               => _n_noop( 'Refund Approved <span class="count">(%s)</span>', 'Refund Approved <span class="count">(%s)</span>', 'woo-refund-and-exchange-lite' ),
			)
		);
		register_post_status(
			'wc-return-cancelled',
			array(
				'label'                     => 'Refund Cancelled',
				'public'                    => true,
				'exclude_from_search'       => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true, /* translators: %s: search term */
				'label_count'               => _n_noop( 'Refund Cancelled <span class="count">(%s)</span>', 'Refund Cancelled <span class="count">(%s)</span>', 'woo-refund-and-exchange-lite' ),
			)
		);
		do_action( 'wps_rma_register_custom_order_status' );
	}

	/**
	 * This function is to register custom order status
	 *
	 * @param array $wps_rma_order_statuses .
	 */
	public function wps_rma_add_custom_order_status( $wps_rma_order_statuses ) {
		$wps_rma_new_order_statuses = array();
		foreach ( $wps_rma_order_statuses as $wps_rma_key => $wps_rma_status ) {

			$wps_rma_new_order_statuses[ $wps_rma_key ] = $wps_rma_status;

			if ( 'wc-completed' === $wps_rma_key ) {
				$wps_rma_new_order_statuses['wc-return-requested'] = esc_html__( 'Refund Requested', 'woo-refund-and-exchange-lite' );
				$wps_rma_new_order_statuses['wc-return-approved']  = esc_html__( 'Refund Approved', 'woo-refund-and-exchange-lite' );
				$wps_rma_new_order_statuses['wc-return-cancelled'] = esc_html__( 'Refund Cancelled', 'woo-refund-and-exchange-lite' );
				$wps_rma_new_order_statuses                        = apply_filters( 'wps_rma_add_custom_order_status', $wps_rma_new_order_statuses );
			}
		}
		return $wps_rma_new_order_statuses;
	}

	/**
	 * Add capabilities for userrole
	 */
	public function wps_rma_role_capability() {
		$wps_rma_customer_role = get_role( 'customer' );
		if ( ! empty( $wps_rma_customer_role ) ) {
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-request', true );
		}

		$wps_rma_customer_role = get_role( 'subscriber' );
		if ( ! empty( $wps_rma_customer_role ) ) {
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-request', true );
		}

		$wps_rma_customer_role = get_role( 'administrator' );
		if ( ! empty( $wps_rma_customer_role ) ) {
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-request', true );
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-approve', true );
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-cancel', true );
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-manage-stock', true );
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-amount', true );
		}

		$wps_rma_customer_role = get_role( 'editor' );
		if ( ! empty( $wps_rma_customer_role ) ) {
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-request', true );
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-approve', true );
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-cancel', true );
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-manage-stock', true );
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-amount', true );
		}

		$wps_rma_customer_role = get_role( 'shop_manager' );
		if ( ! empty( $wps_rma_customer_role ) ) {
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-request', true );
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-approve', true );
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-cancel', true );
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-manage-stock', true );
			$wps_rma_customer_role->add_cap( 'wps-rma-refund-amount', true );
		}
	}

	/**
	 * Include the refund request temail template.
	 *
	 * @param string $order_id .
	 */
	public function wps_rma_refund_req_email( $order_id ) {
		include_once WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'common/partials/email_template/woo-refund-and-exchange-lite-refund-request-email.php';
	}

	/**
	 *  Multisite compatibility .
	 *
	 * @param object $new_site .
	 * @return void
	 */
	public function wps_rma_plugin_on_create_blog( $new_site ) {
		if ( ! function_exists( 'is_plugin_active_for_network' ) ) {
			require_once ABSPATH . '/wp-admin/includes/plugin.php';
		}
		// Check if the plugin has been activated on the network .
		if ( is_plugin_active_for_network( 'woo-refund-and-exchange-lite/woocommerce-refund-and-exchange-lite.php' ) ) {
			$blog_id = $new_site->blog_id;
			// Switch to newly created site .
			switch_to_blog( $blog_id );
			require_once WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'includes/class-woo-refund-and-exchange-lite-activator.php';
			Woo_Refund_And_Exchange_Lite_Activator::wps_rma_create_pages();
			update_option( 'wps_rma_plugin_standard_multistep_done', 'yes' );
			restore_current_blog();
		}
	}

	/**
	 * Send refund request accept email to customer
	 *
	 * @param string $order_id .
	 */
	public function wps_rma_refund_req_accept_email( $order_id ) {
		include_once WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/email_template/woo-refund-and-exchange-lite-refund-request-accept-email.php';
	}

	/**
	 * Send refund request cancel email to customer.
	 *
	 * @param string $order_id .
	 */
	public function wps_rma_refund_req_cancel_email( $order_id ) {
		include_once WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/email_template/woo-refund-and-exchange-lite-refund-request-cancel-email.php';
	}

	/**
	 * Function is used for the sending the track data.
	 *
	 * @param boolean $override .
	 */
	public function wps_rma_tracker_send_event( $override = false ) {
		require WC()->plugin_path() . '/includes/class-wc-tracker.php';

		$last_send = get_option( 'wps_rma_tracker_last_send' );
		if ( ! apply_filters( 'wpswings_tracker_send_override', $override ) ) {
			// Send a maximum of once per week by default.
			$last_send = $this->wps_wrael_last_send_time();
			if ( $last_send && $last_send > apply_filters( 'wpswings_tracker_last_send_interval', strtotime( '-1 week' ) ) ) {
				return;
			}
		} else {
			// Make sure there is at least a 1 hour delay between override sends, we don't want duplicate calls due to double clicking links.
			$last_send = $this->wps_wrael_last_send_time();
			if ( $last_send && $last_send > strtotime( '-1 hours' ) ) {
				return;
			}
		}
		$api_route  = '';
		$api_route  = 'mp';
		$api_route .= 's';
		// Update time first before sending to ensure it is set.
		update_option( 'wps_rma_tracker_last_send', time() );
		$params  = WC_Tracker::get_tracking_data();
		$params  = apply_filters( 'wpswings_tracker_params', $params );
		$api_url = 'https://tracking.wpswings.com/wp-json/' . $api_route . '-route/v1/' . $api_route . '-testing-data/';
		$sucess  = wp_safe_remote_post(
			$api_url,
			array(
				'method' => 'POST',
				'body'   => wp_json_encode( $params ),
			)
		);
	}

	/**
	 * Get the updated time.
	 *
	 * @name wps_wrael_last_send_time
	 *
	 * @since 1.0.0
	 */
	public function wps_wrael_last_send_time() {
		return apply_filters( 'wpswings_tracker_last_send_time', get_option( 'wpswings_tracker_last_send', false ) );
	}

	/**
	 * Update the option for settings from the multistep form.
	 */
	public function wps_rma_standard_save_settings_filter() {
		check_ajax_referer( 'ajax-nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'You do not have permission to perform this action.', 'woo-refund-and-exchange-lite' ) ), 403 );
		}
		unset( $_POST['action'] );
		unset( $_POST['nonce'] );
		$checked_refund          = isset( $_POST['checkedRefund'] ) ? 'true' === sanitize_text_field( wp_unslash( $_POST['checkedRefund'] ) ) : false;
		$checked_order_msg       = isset( $_POST['checkedOrderMsg'] ) ? 'true' === sanitize_text_field( wp_unslash( $_POST['checkedOrderMsg'] ) ) : false;
		$checked_order_msg_email = isset( $_POST['checkedOrderMsgEmail'] ) ? 'true' === sanitize_text_field( wp_unslash( $_POST['checkedOrderMsgEmail'] ) ) : false;
		$checked_exchange        = isset( $_POST['checkedExchange'] ) ? 'true' === sanitize_text_field( wp_unslash( $_POST['checkedExchange'] ) ) : false;
		$checked_cancel          = isset( $_POST['checkedCancel'] ) ? 'true' === sanitize_text_field( wp_unslash( $_POST['checkedCancel'] ) ) : false;
		$checked_cancel_prod     = isset( $_POST['checkedCancelProd'] ) ? 'true' === sanitize_text_field( wp_unslash( $_POST['checkedCancelProd'] ) ) : false;
		$checked_wallet          = isset( $_POST['checkedWallet'] ) ? 'true' === sanitize_text_field( wp_unslash( $_POST['checkedWallet'] ) ) : false;
		$checked_cod             = isset( $_POST['checkedCOD'] ) ? 'true' === sanitize_text_field( wp_unslash( $_POST['checkedCOD'] ) ) : false;
		$checked_conset          = isset( $_POST['consetCheck'] ) ? 'true' === sanitize_text_field( wp_unslash( $_POST['consetCheck'] ) ) : false;
		$checked_reset_license   = isset( $_POST['checkedResetLicense'] ) ? 'true' === sanitize_text_field( wp_unslash( $_POST['checkedResetLicense'] ) ) : false;
		$license_code            = isset( $_POST['licenseCode'] ) ? sanitize_text_field( wp_unslash( $_POST['licenseCode'] ) ) : '';
		if ( $checked_refund ) {
			update_option( 'wps_rma_refund_enable', 'on' );
		}
		if ( $checked_order_msg ) {
			update_option( 'wps_rma_general_om', 'on' );
		}
		if ( $checked_order_msg_email ) {
			update_option( 'wps_rma_order_email', 'on' );
		}
		if ( $checked_exchange ) {
			update_option( 'wps_rma_exchange_enable', 'on' );
		}
		if ( $checked_cancel ) {
			update_option( 'wps_rma_cancel_enable', 'on' );
		}
		if ( $checked_cancel_prod ) {
			update_option( 'wps_rma_cancel_product', 'on' );
		}
		if ( $checked_wallet ) {
			update_option( 'wps_rma_wallet_enable', 'on' );
		}
		if ( $checked_cod ) {
			update_option( 'wps_rma_hide_rec', 'on' );
		}
		if ( $checked_conset ) {
			update_option( 'wrael_enable_tracking', 'on' );
		}
		if ( $checked_reset_license ) {
			update_option( 'mwr_radio_reset_license', 'on' );
		}
		if ( ! empty( $license_code ) && function_exists( 'wps_rma_license_activate' ) ) {
			wps_rma_license_activate( $license_code );
		}
		update_option( 'wps_rma_plugin_standard_multistep_done', 'yes' );
		wp_send_json( 'yes' );
	}

	/**
	 * Used to Remove the 0 amount refund
	 *
	 * @param array  $results .
	 * @param object $args .
	 * @return results
	 */
	public function wps_rma_woocommerce_get_order_item_totals( $results, $args ) {

		if ( is_account_page() || ( function_exists( 'get_current_screen' ) && isset( get_current_screen()->id ) && ! empty( get_current_screen() ) && 'shop_order' === get_current_screen()->id ) ) {
			$wps_refund = wps_rma_get_meta_data( $args['parent'], 'wps_rma_refund_info', true );

			foreach ( $results as $key => $value ) {
				if ( is_object( $value ) && 'shop_order_refund' === $value->get_type() ) {
					$refund_amount = floatval( $value->get_amount() );
					if ( empty( $refund_amount ) ) {
						if ( is_array( $wps_refund ) && ! empty( $wps_refund ) && in_array( $value->get_id(), $wps_refund, true ) ) {

							unset( $results[ $key ] );
						}
					}
				}
			}
		}
		return $results;
	}
	/**
	 * Request Cancellation by the user
	 */
	public function wps_rma_cancel_return_request_callback() {
		check_ajax_referer( 'wps_rma_ajax_security', 'security_check' );

		// WPS-8386: Spam protection on the withdrawal (cancel-request) form.
		// The cancel form has no Turnstile widget and is already authorised by user or order key.
		$spam_result = $this->wps_rma_run_spam_checks( 'cancel_request', false );
		if ( is_wp_error( $spam_result ) ) {
			echo wp_json_encode( array( 'flag' => false, 'message' => $spam_result->get_error_message() ) );
			wp_die();
		}

		$order_id  = isset( $_POST['order_id'] ) ? filter_input( INPUT_POST, 'order_id' ) : '';
		$order_key = isset( $_POST['order_key'] ) ? sanitize_text_field( wp_unslash( $_POST['order_key'] ) ) : '';
		$order = wc_get_order( $order_id );
		if ( $order ) {
			$user_id = $order->get_user_id();
			// Check if the user ID is not the current user or if not an admin, security purpose.
			$user              = wp_get_current_user();
			$allowed_roles     = array( 'administrator', 'shop_manager' );
			// Guest orders (user_id 0) are authorized via the order key instead of user identity.
			if ( ( 0 === $user_id && $order->get_order_key() && hash_equals( $order->get_order_key(), $order_key ) ) || ( $user_id > 0 && get_current_user_id() === $user_id ) || array_intersect( $allowed_roles, $user->roles ) ) {
				$products = wps_rma_get_meta_data( $order_id, 'wps_rma_return_product', true );
				$response = wps_rma_return_req_cancel_callback( $order_id, $products, true );
			} else {
				echo wp_json_encode(
					array(
						'flag' => false,
						'message' => esc_html__( 'You are not authorized to cancel this return request.', 'woo-refund-and-exchange-lite' ),
					)
				);
				wp_die();
			}
		}

		echo wp_json_encode( $response );
		wp_die();
	}

	/**
	 * Fetch the submitted form data for th order.
	 */
	public function wps_rma_fetch_order_msgs_callback() {

		check_ajax_referer( 'ajax-nonce', 'nonce' );

		$order_id  = isset( $_POST['order_id'] ) ? filter_input( INPUT_POST, 'order_id' ) : '';
		$order_key = isset( $_POST['order_key'] ) ? sanitize_text_field( wp_unslash( $_POST['order_key'] ) ) : '';

		$order = wc_get_order( $order_id );
		if ( $order ) {
			$order_msg_role_status = wps_rma_order_message_role_allowed();
			if ( 'yes' !== $order_msg_role_status ) {
				echo wp_json_encode(
					array(
						'flag'    => false,
						'message' => $order_msg_role_status,
					)
				);
				wp_die();
			}

			$user_id       = $order->get_user_id();
			$user          = wp_get_current_user();
			$allowed_roles = array( 'administrator', 'shop_manager' );
			// Guest orders (user_id 0) are authorized via the order key instead of user identity.
			if ( ( 0 === $user_id && $order->get_order_key() && hash_equals( $order->get_order_key(), $order_key ) ) || ( $user_id > 0 && get_current_user_id() === $user_id ) || array_intersect( $allowed_roles, $user->roles ) ) {
				$wps_order_messages = wps_rma_get_meta_data( $order_id, 'wps_cutomer_order_msg', true );

				echo wp_json_encode( $wps_order_messages );
				wp_die();
			} else {
				echo wp_json_encode(
					array(
						'flag'    => false,
						'message' => esc_html__( 'You are not authorized to view this order messages.', 'woo-refund-and-exchange-lite' ),
					)
				);
				wp_die();
			}
		}
	}

	/**
	 * Handling the order message form submission.
	 */
	public function wps_rma_send_order_msg_callback() {
		check_ajax_referer( 'ajax-nonce', 'nonce' );
		global $wp_filesystem;

		if ( ! function_exists( 'WP_Filesystem' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}
		WP_Filesystem();

		$order_id = isset( $_POST['order_id'] ) ? filter_input( INPUT_POST, 'order_id' ) : '';
		$msg      = isset( $_POST['msg'] ) ? filter_input( INPUT_POST, 'msg' ) : '';
		$order    = wc_get_order( $order_id );
		// Determine sender from actual user role, not client-supplied value.
		$current_user       = wp_get_current_user();
		$privileged_roles   = array( 'editor', 'administrator', 'shop_manager' );
		if ( array_intersect( $privileged_roles, $current_user->roles ) ) {
			$sender = 'Shop Manager';
			$to     = $order->get_billing_email();
		} else {
			$sender = 'Customer';
			$to     = get_option( 'woocommerce_email_from_address', get_option( 'admin_email' ) );
		}

		$order_msg_role_status = wps_rma_order_message_role_allowed();
		if ( 'yes' !== $order_msg_role_status ) {
			echo wp_json_encode(
				array(
					'status' => 403,
					'msg'    => $order_msg_role_status,
				)
			);
			wp_die();
		}

		$order = wc_get_order( $order_id );
		$user_id = $order->get_user_id();
		$user              = wp_get_current_user();
		$allowed_roles     = array( 'editor', 'administrator', 'shop_manager' );
		// Check if the user ID is not the current user or if not an admin.
		if ( ( $user_id > 0 && get_current_user_id() === $user_id ) || array_intersect( $allowed_roles, $user->roles ) ) {
			if ( 'on' === get_option( 'wps_rma_general_enable_om_attachment' ) && 'on' === get_option( 'wps_rma_general_om_attachment_mandatory' ) && empty( $_FILES['wps_order_msg_attachment']['tmp_name'][0] ) ) {
				echo wp_json_encode(
					array(
						'status' => 400,
						'msg'    => esc_html__( 'Please attach a file to send your message.', 'woo-refund-and-exchange-lite' ),
					)
				);
				wp_die();
			}
			$wps_rma_customer_contact_order_message_get = wps_rma_get_meta_data( $order_id, 'wps_rma_customer_contact_order_message', true );
			$wps_rma_customer_contact_order_message     = isset( $_POST['wps_rma_customer_contact_order_message'] ) ? sanitize_text_field( wp_unslash( $_POST['wps_rma_customer_contact_order_message'] ) ) : '';
			if ( $wps_rma_customer_contact_order_message && empty( $wps_rma_customer_contact_order_message_get ) ) {
				wps_rma_update_meta_data( $order_id, 'wps_rma_customer_contact_order_message', $wps_rma_customer_contact_order_message );
			}
			$filename   = array();
			$attachment = array();

			if ( isset( $_FILES['wps_order_msg_attachment']['tmp_name'] ) && ! empty( $_FILES['wps_order_msg_attachment']['tmp_name'] ) ) {
				$count         = count( $_FILES['wps_order_msg_attachment']['tmp_name'] );
				$file_uploaded = false;
				if ( isset( $_FILES['wps_order_msg_attachment']['tmp_name'][0] ) && ! empty( $_FILES['wps_order_msg_attachment']['tmp_name'][0] ) ) {
					$file_uploaded = true;
				}
				if ( $file_uploaded ) {
					for ( $i = 0; $i < $count; $i++ ) {
						if ( isset( $_FILES['wps_order_msg_attachment']['tmp_name'][ $i ] ) && isset( $_FILES['wps_order_msg_attachment']['name'][ $i ] ) ) {
							$directory = ABSPATH . 'wp-content/attachment';
							if ( ! file_exists( $directory ) ) {
								wp_mkdir_p( $directory );
							}

							$file_format = pathinfo( sanitize_file_name( $_FILES['wps_order_msg_attachment']['name'][ $i ] ), PATHINFO_EXTENSION );

							$file_name = wps_rma_generate_random_filename( $file_format );

							$f_name     = isset( $_FILES['wps_order_msg_attachment']['name'][ $i ] ) ? sanitize_file_name( wp_unslash( $_FILES['wps_order_msg_attachment']['name'][ $i ] ) ) : '';
							if ( 'png' === $file_format || 'jpeg' === $file_format || 'jpg' === $file_format ) {
								$sourcepath = sanitize_text_field( wp_unslash( $_FILES['wps_order_msg_attachment']['tmp_name'][ $i ] ) );
								$targetpath = $directory . '/' . sanitize_file_name( $file_name );

								if ( $wp_filesystem->move( $sourcepath, $targetpath, true ) ) {
									wps_rma_set_attachment_file_permissions( $targetpath );

									$filename[ $i ] ['img'] = true;
									$filename[ $i ]['name'] = $file_name;
									$attachment[ $i ]       = $targetpath;
								}
							}
						}
					}
				}
			}
			// phpcs:enable
			$date                         = strtotime( gmdate( 'Y-m-d H:i:s' ) );
			$order_msg[ $date ]['sender'] = $sender;
			$order_msg[ $date ]['msg']    = $msg;
			$order_msg[ $date ]['files']  = $filename;
			$get_msg                      = wps_rma_get_meta_data( $order_id, 'wps_cutomer_order_msg', true );
			if ( isset( $get_msg ) && ! empty( $get_msg ) ) {
				array_push( $get_msg, $order_msg );
			} else {
				$get_msg = array();
				array_push( $get_msg, $order_msg );
			}
			wps_rma_update_meta_data( $order_id, 'wps_cutomer_order_msg', $get_msg );
			$restrict_mail =
			// Allow/Disallow Email.
			apply_filters( 'wps_rma_restrict_order_msg_mails', false );

			do_action( 'wps_rma_do_something_on_view_order_message', $order_id, $msg, $sender, $to );

			if ( ! $restrict_mail ) {
				$order = wc_get_order( $order_id );
				$lang  = $order->get_meta( 'wpml_language' );
				do_action( 'wpml_switch_language', $lang );

				$customer_email = WC()->mailer()->emails['wps_rma_order_messages_email'];
				$email_status   = $customer_email->trigger( $msg, $attachment, $to, $order_id );
			}
		}

		$res = array(
			'status' => 200,
			'msg' => '',
		);
		echo wp_json_encode( $res );
		wp_die();
	}

	/**
	 * Save the customer SMS number from the order message page, without sending a message.
	 */
	public function wps_rma_save_order_msg_contact_callback() {
		check_ajax_referer( 'ajax-nonce', 'nonce' );

		$order_id = isset( $_POST['order_id'] ) ? absint( wp_unslash( $_POST['order_id'] ) ) : 0;
		$order    = $order_id ? wc_get_order( $order_id ) : false;
		$user_id  = $order ? $order->get_user_id() : 0;

		// Same access rule as sending an order message: the order owner or a shop manager.
		if ( ! $order || ! ( ( $user_id > 0 && get_current_user_id() === $user_id ) || array_intersect( array( 'editor', 'administrator', 'shop_manager' ), wp_get_current_user()->roles ) ) ) {
			wp_send_json_error( array( 'msg' => esc_html__( 'You are not allowed to update this order.', 'woo-refund-and-exchange-lite' ) ), 403 );
		}

		// Digits with the country code, no '+', as the SMS senders expect.
		$number = isset( $_POST['wps_rma_customer_contact_order_message'] ) ? preg_replace( '/\D/', '', sanitize_text_field( wp_unslash( $_POST['wps_rma_customer_contact_order_message'] ) ) ) : '';
		if ( strlen( $number ) < 7 || strlen( $number ) > 15 ) {
			wp_send_json_error( array( 'msg' => esc_html__( 'Please enter a valid phone number with the country code.', 'woo-refund-and-exchange-lite' ) ), 400 );
		}

		wps_rma_update_meta_data( $order_id, 'wps_rma_customer_contact_order_message', $number );
		wp_send_json_success( array( 'msg' => esc_html__( 'Phone number saved. You will receive SMS updates for this order.', 'woo-refund-and-exchange-lite' ) ) );
	}
}
