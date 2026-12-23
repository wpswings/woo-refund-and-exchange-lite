<?php
/**
 *
 * A class definition that to migrate the previous version setting.
 *
 * @link  https://wpswings.com/
 * @since 1.0.0
 *
 * @package    woo-refund-and-exchange-lite
 * @subpackage woo-refund-and-exchange-lite/includes
 */

use Automattic\WooCommerce\Utilities\OrderUtil;

if ( ! function_exists( 'wps_rma_show_buttons' ) ) {
	/**
	 * Check all the condition whether to show refund buttons or not.
	 *
	 * @param string $func  is current functinality name i.e refund/exchange/cancel.
	 * @param object $order is the order object.
	 */
	function wps_rma_show_buttons( $func, $order ) {
		$show_button          = 'yes';
		$setting_saved        = get_option( 'policies_setting_option', array() );
		$check                = get_option( 'wps_rma_' . $func . '_enable', false );
		$get_specific_setting = array();

		// user role feature for refund.
		if ( 'refund' == $func ) {

			$wps_rma_allow_refund_user_role = get_option( 'wps_rma_disable_' . $func . '_user_role' );
			$wps_rma_refund_allowed_user_roles = get_option( 'wps_rma_' . $func . '_disable_user_roles' );

			$current_user = wp_get_current_user();
			$current_user_roles = (array) $current_user->roles;

			$is_user_allowed_refund = false;
			if ( 'on' === $wps_rma_allow_refund_user_role ) {
				if ( ! empty( $wps_rma_refund_allowed_user_roles ) && is_array( $wps_rma_refund_allowed_user_roles ) ) {
					// Check if user's role is in the allowed roles.
					foreach ( $current_user_roles as $role ) {
						if ( in_array( $role, $wps_rma_refund_allowed_user_roles, true ) ) {
							$is_user_allowed_refund = true;
							break;
						}
					}
				}
			}

			if ( $is_user_allowed_refund ) {
				// User is allowed to request refund.
				$show_button = esc_html__( 'You Are not allow to do refund request', 'woo-refund-and-exchange-lite' );
			} else {
				// User is NOT allowed to request refund.
				$show_button = 'yes';
			}
			$wps_rma_disable_refund_user_count = get_option( 'wps_rma_disable_refund_user_count' );
			if ( 'on' == $wps_rma_disable_refund_user_count ) {

				$current_user = wp_get_current_user();
				$user_id = $current_user->ID;
	
				$refund_request_count = get_user_meta( $user_id, 'wps_rma_user_refund_request_count', true );
	
				$max_refund_request_count = get_option( 'wps_rma_refund_limit', 0 );
	
				if ( $refund_request_count >= $max_refund_request_count && $max_refund_request_count > 0 ){
	
					$show_button = esc_html__( 'You have reached the maximum number of refund requests allowed.', 'woo-refund-and-exchange-lite' );
				} else {
					$show_button = 'yes';
				}
			}

			$wps_rma_disable_refund_specific_user = get_option( 'wps_rma_disable_refund_specific_user' );
			if( 'on' == $wps_rma_disable_refund_specific_user ){

				$current_user = wp_get_current_user();
				$user_email = $current_user->user_email;

				$refund_disable_specific_users = get_option( 'wps_rma_refund_disable_specific_users', array() );
				if ( $refund_disable_specific_users ){

					if( in_array( $user_email, $refund_disable_specific_users ) ){
	
						$show_button = esc_html__( 'You are restricted from making refund requests.', 'woo-refund-and-exchange-lite' );
					} else {
						$show_button = 'yes';
					}
				}
			}

		}
		// user role feature for refund.

		if ( 'on' === $check ) {
			$get_setting = get_option( 'policies_setting_option', array() );
			$get_specific_setting = array_filter(
				isset( $get_setting['wps_rma_setting'] ) ? $get_setting['wps_rma_setting'] : array(),
				function ( $item ) use ( $func ) {
					return ( isset( $item['row_functionality'] ) ? $item['row_functionality'] : 'refund' ) == $func; // #231.
				}
			);
			$get_specific_setting = array_values( $get_specific_setting );

			// Handling tax policy.
			$is_tax_policy = array_filter(
				$get_specific_setting,
				function ( $item ) {
					return isset( $item['row_policy'] ) && 'wps_rma_tax_handling' === $item['row_policy'];
				}
			);
			$is_tax_policy = array_values( $is_tax_policy );
			if ( ! empty( $is_tax_policy ) && isset( $is_tax_policy[0] ) && isset( $is_tax_policy[0]['row_tax'] ) && 'wps_rma_inlcude_tax' === $is_tax_policy[0]['row_tax'] ) {
				update_option( $func . '_wps_rma_tax_handling', 'wps_rma_inlcude_tax' );
			} elseif ( ! empty( $is_tax_policy ) && isset( $is_tax_policy[0] ) && isset( $is_tax_policy[0]['row_tax'] ) && 'wps_rma_exclude_tax' === $is_tax_policy[0]['row_tax'] ) {
				update_option( $func . '_wps_rma_tax_handling', 'wps_rma_exclude_tax' );
			} else {
				update_option( $func . '_wps_rma_tax_handling', '' );
			}

			// Handling max days policy.
			$order_date = date_i18n( 'y-m-d', strtotime( $order->get_date_created() ) );
			$today_date = date_i18n( 'y-m-d' );
			$order_date = apply_filters( 'wps_order_status_start_date', strtotime( $order_date ), $order );
			$today_date = strtotime( $today_date );
			$days       = $today_date - $order_date;
			$day_diff   = floor( $days / ( 60 * 60 * 24 ) );

			$is_max_days_policy = array_filter(
				$get_specific_setting,
				function ( $item ) {
					return isset( $item['row_policy'] ) && 'wps_rma_maximum_days' === $item['row_policy'];
				}
			);
			$is_max_days_policy = array_values( $is_max_days_policy );

			if ( ! empty( $is_max_days_policy ) && isset( $is_max_days_policy[0] ) && isset( $is_max_days_policy[0]['row_policy'] ) && 'wps_rma_maximum_days' === $is_max_days_policy[0]['row_policy'] && ! empty( $is_max_days_policy[0]['row_value'] ) ) {
				$row_value = isset( $is_max_days_policy[0]['row_value'] ) ? $is_max_days_policy[0]['row_value'] : null;
				$row_condition = isset( $is_max_days_policy[0]['row_conditions1'] ) ? $is_max_days_policy[0]['row_conditions1'] : null;

				if ( 'wps_rma_less_than' === $row_condition ) {
					if ( $day_diff < floatval( $row_value ) ) {
						$show_button = 'yes';
					} else {
						$show_button = ucfirst( $func ) . esc_html__( ' days exceed must be less than ', 'woo-refund-and-exchange-lite' ) . $row_value;
					}
				} elseif ( 'wps_rma_greater_than' === $row_condition ) {
					if ( $day_diff > floatval( $row_value ) ) {
						$show_button = 'yes';
					} else {
						$show_button = ucfirst( $func ) . esc_html__( ' days must be greater than ', 'woo-refund-and-exchange-lite' ) . $row_value;
					}
				} elseif ( 'wps_rma_less_than_equal' === $row_condition ) {
					if ( $day_diff <= floatval( $row_value ) ) {
						$show_button = 'yes';
					} else {
						$show_button = ucfirst( $func ) . esc_html__( ' days must be less than equal to ', 'woo-refund-and-exchange-lite' ) . $row_value;
					}
				} elseif ( 'wps_rma_greater_than_equal' === $row_condition ) {
					if ( $day_diff >= floatval( $row_value ) ) {
						$show_button = 'yes';
					} else {
						$show_button = ucfirst( $func ) . esc_html__( ' days must be greater than equal to ', 'woo-refund-and-exchange-lite' ) . $row_value;
					}
				}
			}

			// Handling order status policy.
			$is_order_status_policy = array_filter(
				$get_specific_setting,
				function ( $item ) {
					return isset( $item['row_policy'] ) && 'wps_rma_order_status' === $item['row_policy'];
				}
			);
			$is_order_status_policy = array_values( $is_order_status_policy );

			if ( ! empty( $is_order_status_policy ) && isset( $is_order_status_policy[0] ) && isset( $is_order_status_policy[0]['row_policy'] ) && 'wps_rma_order_status' === $is_order_status_policy[0]['row_policy'] && ! empty( $is_order_status_policy[0]['row_statuses'] ) && 'yes' === $show_button ) {
				$row_condition = isset( $is_order_status_policy[0]['row_conditions2'] ) ? $is_order_status_policy[0]['row_conditions2'] : null;
				$row_statuses = isset( $is_order_status_policy[0]['row_statuses'] ) ? $is_order_status_policy[0]['row_statuses'] : array();

				if ( 'wps_rma_equal_to' === $row_condition ) {
					if ( in_array( 'wc-' . $order->get_status(), $row_statuses, true ) ) {
						$show_button = 'yes';
					} else {
						$show_button = ucfirst( $func ) . esc_html__( ' request can not make on this order.', 'woo-refund-and-exchange-lite' );
					}
				} elseif ( 'wps_rma_not_equal_to' === $row_condition ) {
					if ( ! in_array( 'wc-' . $order->get_status(), $row_statuses, true ) ) {
						$show_button = 'yes';
					} else {
						$show_button = ucfirst( $func ) . esc_html__( ' request can not make on this order.', 'woo-refund-and-exchange-lite' );
					}
				}
			}
		} else {
			$show_button = ucfirst( $func ) . esc_html__( ' request is disabled.', 'woo-refund-and-exchange-lite' );
		}
		$products = wps_rma_get_meta_data( $order->get_id(), 'wps_rma_return_product', true );
		if ( isset( $products ) && ! empty( $products ) && ! wps_rma_pro_active() && 'yes' === $show_button ) {
			foreach ( $products as $date => $product ) {
				if ( 'complete' === $product['status'] ) {
					$show_button = esc_html__( 'Your refund request has already been accepted.', 'woo-refund-and-exchange-lite' );
				}
				// #237: A pending request must NOT hide the Refund button / block the form —
				// logged-in customers, shop managers and REST can view/update it (pre-filled).
				// The guest-return lookup checks pending requests separately (#214), see
				// wps_rma_order_has_pending_refund_request().
			}
		}
		if ( 'on' === get_option( 'wps_rma_return_time_policy' ) ) {
			$wps_rma_from_time = get_option( 'wps_rma_time_duration_from', false );
			$wps_rma_to_time   = get_option( 'wps_rma_time_duration_to', false );
			if ( $wps_rma_from_time && $wps_rma_to_time && ( strtotime( current_time( 'h:i A' ) ) < strtotime( $wps_rma_from_time ) || strtotime( current_time( 'h:i A' ) ) > strtotime( $wps_rma_to_time ) ) ) {
				$show_button = ucfirst( $func ) . esc_html__( 'is not available right now, Please try again later', 'woo-refund-and-exchange-lite' );
			}
		}
		return apply_filters( 'wps_rma_policies_functionality_extend', $show_button, $func, $order, $get_specific_setting );
	}
}

if ( ! function_exists( 'wps_rma_order_has_pending_refund_request' ) ) {
	/**
	 * Whether the order already has a pending (not yet accepted/cancelled) return request.
	 *
	 * Used by the guest-return flow (#214) so that it can show a clear
	 * "already in progress" message before any policy/order-status rule runs.
	 *
	 * @param WC_Order|int $order Order object or ID.
	 * @return bool
	 */
	function wps_rma_order_has_pending_refund_request( $order ) {
		$order_id = $order instanceof WC_Order ? $order->get_id() : absint( $order );
		if ( ! $order_id ) {
			return false;
		}
		$products = wps_rma_get_meta_data( $order_id, 'wps_rma_return_product', true );
		if ( ! empty( $products ) && is_array( $products ) ) {
			foreach ( $products as $product ) {
				if ( is_array( $product ) && isset( $product['status'] ) && 'pending' === $product['status'] ) {
					return true;
				}
			}
		}
		return false;
	}
}

if ( ! function_exists( 'wps_rma_order_message_role_allowed' ) ) {
	/**
	 * Check whether the current user's role is permitted to use the order message feature.
	 *
	 * @return string 'yes' if allowed, otherwise a rejection message.
	 */
	function wps_rma_order_message_role_allowed() {
		$show_button = 'yes';

		$wps_rma_disable_order_message_user_role  = get_option( 'wps_rma_disable_order_message_user_role' );
		$wps_rma_order_message_disable_user_roles = get_option( 'wps_rma_order_message_disable_user_roles' );

		if ( 'on' === $wps_rma_disable_order_message_user_role && ! empty( $wps_rma_order_message_disable_user_roles ) && is_array( $wps_rma_order_message_disable_user_roles ) ) {
			$current_user        = wp_get_current_user();
			$current_user_roles  = (array) $current_user->roles;

			foreach ( $current_user_roles as $role ) {
				if ( in_array( $role, $wps_rma_order_message_disable_user_roles, true ) ) {
					$show_button = esc_html__( 'You are not allowed to use the order message feature.', 'woo-refund-and-exchange-lite' );
					break;
				}
			}
		}

		return apply_filters( 'wps_rma_order_message_role_allowed', $show_button );
	}
}

if ( ! function_exists( 'wps_wrma_format_price' ) ) {
	/**
	 * Format the price showing on the frontend and the backend
	 *
	 * @param mixed $price is current showing price.
	 * @param mixed $currency_symbol .
	 */
	function wps_wrma_format_price( $price, $currency_symbol ) {
		$price           = apply_filters( 'formatted_woocommerce_price', number_format( (float) $price, wc_get_price_decimals(), wc_get_price_decimal_separator(), wc_get_price_thousand_separator() ), $price, wc_get_price_decimals(), wc_get_price_decimal_separator(), wc_get_price_thousand_separator() );
		$price           = apply_filters( 'wps_rma_price_change_everywhere', $price );
		$currency_pos    = get_option( 'woocommerce_currency_pos' );
		switch ( $currency_pos ) {
			case 'left':
				$uprice = $currency_symbol . '<span class="wps_wrma_formatted_price">' . $price . '</span>';
				break;
			case 'right':
				$uprice = '<span class="wps_wrma_formatted_price">' . $price . '</span>' . $currency_symbol;
				break;
			case 'left_space':
				$uprice = $currency_symbol . '&nbsp;<span class="wps_wrma_formatted_price">' . $price . '</span>';
				break;
			case 'right_space':
				$uprice = '<span class="wps_wrma_formatted_price">' . $price . '</span>&nbsp;' . $currency_symbol;
				break;
		}
		return $uprice;
	}
}
if ( ! function_exists( 'wps_rma_pro_active' ) ) {
	/**
	 * Check Pro Active.
	 */
	function wps_rma_pro_active() {
		return apply_filters( 'wps_rma_check_pro_active', false );
	}
}
if ( ! function_exists( 'wps_rma_save_return_request_callback' ) ) {
	/**
	 * This function is a callback function to save return request.
	 *
	 * @param int    $order_id .
	 * @param array  $payment_method .
	 * @param string $return_products .
	 */
	function wps_rma_save_return_request_callback( $order_id, $payment_method, $return_products ) {
		$order = wc_get_order( $order_id );
		if ( empty( wps_rma_get_meta_data( $order_id, 'wps_rma_request_made', true ) ) ) {
			$item_id = array();
		} else {
			$item_id = wps_rma_get_meta_data( $order_id, 'wps_rma_request_made', true );
		}
		$item_ids = array();
		// Gift Card Code Compatibility.
		$gift_card_product = false;
		$gift_item_id      = '';
		$exp_flag          = false;
		if ( isset( $return_products['products'] ) && ! empty( $return_products['products'] ) && is_array( $return_products['products'] ) ) {
			foreach ( $return_products['products'] as $post_key => $post_value ) {
				$item_id[ $post_value['item_id'] ] = 'pending';
				$item_ids[]                        = $post_value['item_id'];

				// Giftcard compatibility code.
				$product_id = $post_value['product_id'];

				$product_types = wp_get_object_terms( $product_id, 'product_type' );
				if ( isset( $product_types[0] ) ) {
					$product_type = $product_types[0]->slug;
					if ( 'wgm_gift_card' === $product_type || 'gw_gift_card' === $product_type ) {
						$gift_card_product = true;
						$gift_item_id      = $post_value['item_id'];
					}
				}
			}
		}
		if ( $gift_card_product && ! empty( $gift_item_id ) ) {

			$coupon = wps_rma_get_meta_data( $order_id, $order_id . '#' . $gift_item_id, true );

			$couponcode = $coupon[0];

			$coupons = new WC_Coupon( $couponcode );

			$usage_count = $coupons->usage_count;

			$exp_date = $coupons->get_data();
			if ( isset( $exp_date['date_expires'] ) && ! empty( $exp_date['date_expires'] ) ) {
				$expiry_date   = $exp_date['date_expires']->date( 'd M Y H:i:s' );
				$now_date      = date_i18n( wc_date_format(), time() ) . ' ' . date_i18n( wc_time_format(), time() );
				$todaydatetime = strtotime( $now_date );
				$expdatetime   = strtotime( $expiry_date );
				$diff          = $expdatetime - $todaydatetime;
				if ( $diff < 0 ) {
					$exp_flag = true;
				}
			}

			if ( $exp_flag ) {
				$response['flag'] = false;
				$response['msg']  = esc_html__( 'Your Giftcard has been expired so you can not proceed with the exchange. Thanks', 'woo-refund-and-exchange-lite' );

				return $response;
			}

			if ( ! empty( $usage_count ) ) {
				$response['flag'] = false;
				$response['msg']  = esc_html__( 'Your Giftcard has been used so you can not proceed with the exchange. Thanks', 'woo-refund-and-exchange-lite' );

				return $response;
			}
		}
		// Quantity check.
		$order_items = $order->get_items();
		foreach ( $order_items as $item_id => $item ) {
			if ( isset( $return_products['products'] ) && ! empty( $return_products['products'] ) && is_array( $return_products['products'] ) ) {
				foreach ( $return_products['products'] as $post_key => $post_value ) {
					if ( $item_id == $post_value['item_id'] ) {
						if ( isset( $post_value['qty'] ) && ! empty( $post_value['qty'] ) && $post_value['qty'] > $item->get_quantity() ) {
							$response['flag'] = false;
							$response['msg']  = esc_html__( 'You are not permitted to request more than the purchased quantity. You will redirect to the My Account Page', 'woo-refund-and-exchange-lite' );
							return $response;
						}
					}
				}
			}
		}
		wps_rma_update_meta_data( $order_id, 'wps_rma_request_made', $item_id );
		$products = wps_rma_get_meta_data( $order_id, 'wps_rma_return_product', true );
		$pending  = true;
		if ( isset( $products ) && ! empty( $products ) ) {
			foreach ( $products as $date => $product ) {
				if ( 'pending' === $product['status'] ) {
						$products[ $date ]           = $return_products;
						$products[ $date ]['status'] = 'pending'; // update requested products.
						$pending                     = false;
						break;
				}
			}
		}
		if ( $pending ) {
			if ( ! is_array( $products ) ) {
				$products = array();
			}
			$products                    = array();
			$date                        = time();
			$products[ $date ]           = $return_products;
			$products[ $date ]['status'] = 'pending';
		}

		wps_rma_update_meta_data( $order_id, 'wps_rma_return_product', $products );

		// Send refund request email to admin and customer.

		$restrict_mail = apply_filters( 'wps_rma_restrict_refund_request_mails', true );
		if ( $restrict_mail ) {
			do_action( 'wps_rma_refund_req_email', $order_id );
		}
		do_action( 'wps_rma_do_something_on_refund', $order_id, $item_ids );

		$order->update_status( 'wc-return-requested' );
		$order->add_order_note( esc_html__( 'User Request to refund product', 'woo-refund-and-exchange-lite' ), true );

		$response['auto_accept'] = apply_filters( 'wps_rma_auto_accept_refund', false );
		$response['flag']        = true;
		$response['msg']         = esc_html__( 'Refund request placed successfully. You have received a notification mail regarding this. You will redirect to the My Account Page', 'woo-refund-and-exchange-lite' );
		return $response;
	}
}
if ( ! function_exists( 'wps_rma_return_req_approve_callback' ) ) {
	/**
	 * Accept return request approve callback.
	 *
	 * @param string  $orderid .
	 * @param array() $products .
	 */
	function wps_rma_return_req_approve_callback( $orderid, $products ) {

		// Fetch and update the return request product.
		if ( isset( $products ) && ! empty( $products ) ) {
			foreach ( $products as $date => $product ) {
				if ( 'pending' === $product['status'] ) {
					$product_datas                     = $product['products'];
					$products[ $date ]['status']       = 'complete';
					$approvdate                        = time();
					$products[ $date ]['approve_date'] = $approvdate;
					break;
				}
			}
		}

		// Update the status.
		wps_rma_update_meta_data( $orderid, 'wps_rma_return_product', $products );

		$request_files = wps_rma_get_meta_data( $orderid, 'wps_rma_return_attachment', true );
		if ( isset( $request_files ) && ! empty( $request_files ) ) {
			foreach ( $request_files as $date => $request_file ) {
				if ( 'pending' === $request_file['status'] ) {
					$request_files[ $date ]['status'] = 'complete';
					break;
				}
			}
		}
		// Update the status.
		wps_rma_update_meta_data( $orderid, 'wps_rma_return_attachment', $request_files );
		$order_obj            = wc_get_order( $orderid );
		$line_items_refund    = array();
		$wps_rma_check_tax    = get_option( 'refund_wps_rma_tax_handling', false );
		$coupon_discount      = get_option( 'wps_rma_refund_deduct_coupon', 'no' );
		$refund_items_details = wps_rma_get_meta_data( $orderid, 'wps_rma_refund_items_details', true );
		if ( ! is_array( $refund_items_details ) ) {
			$refund_items_details = array();
		}
		// add refund item related info for wc_create_refund.
		if ( isset( $product_datas ) && ! empty( $product_datas ) ) {
			foreach ( $order_obj->get_items() as $item_id => $item ) {
				$product = apply_filters( 'woocommerce_order_item_product', $order_obj->get_product_from_item( $item ), $item );
				foreach ( $product_datas as $requested_product ) {
					if ( $item_id == $requested_product['item_id'] ) {
						if ( $item['product_id'] == $requested_product['product_id'] || $item['variation_id'] == $requested_product['variation_id'] ) {
							$product = apply_filters( 'woocommerce_order_item_product', $order_obj->get_product_from_item( $item ), $item );
							if ( 'on' === $coupon_discount ) {
								$prod_price = $item->get_total();
							} else {
								$prod_price = $item->get_subtotal();
							}
							if ( 'wps_rma_inlcude_tax' === $wps_rma_check_tax ) {
								// Refund the tax against the order's own tax rate IDs, for the returned quantity only.
								$line_items_refund[ $item_id ]['refund_tax'] = wps_rma_get_item_refund_taxes( $item, $requested_product['qty'], 'on' === $coupon_discount );
							}
							$line_items_refund[ $item_id ]['qty']          = $requested_product['qty'];
							$line_items_refund[ $item_id ]['refund_total'] = wc_format_decimal( $prod_price * $requested_product['qty'] / $item->get_quantity() );

							if ( ! empty( $refund_items_details ) && isset( $refund_items_details[ $item_id ] ) ) {
								$get_qty                          = $refund_items_details[ $item_id ];
								$refund_items_details[ $item_id ] = $get_qty + $requested_product['qty'];
							} else {
								$refund_items_details[ $item_id ] = $requested_product['qty'];
							}
						}
					}
				}
			}
			$pro_active = wps_rma_pro_active();
			$wps_rma_allow_refund_shipping_charge = get_option( 'wps_rma_allow_refund_shipping_charge' );

			if ( empty( $pro_active ) && 'on' == $wps_rma_allow_refund_shipping_charge ) {

				$shipping_methods = $order_obj->get_items( 'shipping' );
				if ( ! empty( $shipping_methods ) && is_array( $shipping_methods ) ) {
					foreach ( $shipping_methods as $index => $shipping_method ) {

						$new_refund_item = array(
							'refund_tax' => array_filter( $shipping_method->get_taxes()['total'], 'strlen' ),
							'qty' => 1,
							'refund_total' => $shipping_method->get_total(),

						);
						$line_items_refund[ $index ] = $new_refund_item;
					}
				}
			}
		}
		wps_rma_update_meta_data( $orderid, 'wps_rma_refund_items_details', $refund_items_details );
		if ( ! empty( $line_items_refund ) ) {
			$refund_items_details = array(
				'amount'         => 0,
				'reason'         => esc_html__( 'Added the return item info', 'woo-refund-and-exchange-lite' ),
				'order_id'       => $orderid,
				'line_items'     => $line_items_refund,
				'refund_payment' => false,
				'restock_items'  => apply_filters( 'wps_rma_auto_restock_item_refund', false, $orderid ),
			);
			wps_rma_update_meta_data( $orderid, 'wps_rma_refund_items', $refund_items_details );
		}

		$update_item_status = wps_rma_get_meta_data( $orderid, 'wps_rma_request_made', true );
		foreach ( wps_rma_get_meta_data( $orderid, 'wps_rma_return_product', true ) as $key => $value ) {
			foreach ( $value['products'] as $key => $value ) {
				if ( isset( $update_item_status[ $value['item_id'] ] ) ) {
					$update_item_status[ $value['item_id'] ] = 'completed';
				}
			}
		}
		wps_rma_update_meta_data( $orderid, 'wps_rma_request_made', $update_item_status );
		// Send refund request accept email to customer.

		do_action( 'wps_rma_return_request_accept', $line_items_refund, $orderid );

		$restrict_mail =
		// Allow/Disallow Email.
		apply_filters( 'wps_rma_restrict_refund_app_mails', true );
		if ( $restrict_mail ) {
			// To Send Refund Request Accept Email.
			do_action( 'wps_rma_refund_req_accept_email', $orderid );
		}

		$order_obj->update_status( 'wc-return-approved' );
		$order_obj->add_order_note( esc_html__( 'User Request of Refund Product is approved', 'woo-refund-and-exchange-lite' ), true );
		$response             = array();
		$response['response'] = 'success';
		return $response;
	}
}
if ( ! function_exists( 'wps_rma_return_req_cancel_callback' ) ) {
	/**
	 * Cancel return request cancel callback.
	 *
	 * @param string $orderid .
	 * @param array  $products .
	 * @param bool   $is_customer_cancelled .
	 */
	function wps_rma_return_req_cancel_callback( $orderid, $products, $is_customer_cancelled ) {
		// Fetch the return request product.
		$cancelled = false;
		if ( isset( $products ) && ! empty( $products ) ) {
			foreach ( $products as $date => $product ) {
				if ( 'pending' === $product['status'] ) {
					$product_datas                    = $product['products'];
					$products[ $date ]['status']      = 'cancel';
					$canceldate                       = time();
					$products[ $date ]['cancel_date'] = $canceldate;
					$cancelled                        = true;
					break;
				}
			}
		}

		// Only a pending request can be cancelled. Without this, a stale page or a direct request
		// could mark an already approved (or refunded) order as "Refund Cancelled" and email the customer.
		if ( ! $cancelled ) {
			return array(
				'response' => 'error',
				'flag'     => false,
				'message'  => esc_html__( 'This return request is no longer pending, so it cannot be cancelled. Please reload the page.', 'woo-refund-and-exchange-lite' ),
			);
		}
		// Update the status.
		wps_rma_update_meta_data( $orderid, 'wps_rma_return_product', $products );

		$request_files = wps_rma_get_meta_data( $orderid, 'wps_rma_return_attachment', true );
		if ( isset( $request_files ) && ! empty( $request_files ) ) {
			foreach ( $request_files as $date => $request_file ) {
				if ( 'pending' === $request_file['status'] ) {
					$request_files[ $date ]['status'] = 'cancel';
				}
			}
		}
		// Update the status.
		wps_rma_update_meta_data( $orderid, 'wps_rma_return_attachment', $request_files );

		// Send the cancel refund request email to customer.

		$restrict_mail =
		// Allow/Disallow Email.
		apply_filters( 'wps_rma_restrict_refund_cancel_mails', true );
		if ( $restrict_mail ) {
			// To Send Refund Request Cancel Email.
			do_action( 'wps_rma_refund_req_cancel_email', $orderid );
		}

		do_action( 'wps_rma_return_request_cancel', $products, $orderid );

		$order_obj = wc_get_order( $orderid );

		$order_obj->update_status( 'wc-return-cancelled' );
		if ( $is_customer_cancelled ) {
			$order_obj->add_order_note( esc_html__( 'User Request of Refund is cancelled by customer', 'woo-refund-and-exchange-lite' ), true );
		} else {
			$order_obj->add_order_note( esc_html__( 'User Request of Refund is cancelled', 'woo-refund-and-exchange-lite' ), true );
		}
		$response             = array();
		$response['response'] = 'success';
		return $response;
	}
}
if ( ! function_exists( 'wps_json_validate' ) ) {
	/**
	 * Validate the json string .
	 *
	 * @param string $string .
	 */
	function wps_json_validate( $string ) {
		// decode the JSON data .
		$result = json_decode( $string );
		// switch and check possible JSON errors .
		switch ( json_last_error() ) {
			case JSON_ERROR_NONE:
				$error = ''; // JSON is valid // No error has occurred.
				break;
			case JSON_ERROR_DEPTH:
				$error = 'The maximum stack depth has been exceeded.';
				break;
			case JSON_ERROR_STATE_MISMATCH:
				$error = 'Invalid or malformed JSON.';
				break;
			case JSON_ERROR_CTRL_CHAR:
				$error = 'Control character error, possibly incorrectly encoded.';
				break;
			case JSON_ERROR_SYNTAX:
				$error = 'Syntax error, malformed JSON.';
				break;
			// PHP >= 5.3.3 .
			case JSON_ERROR_UTF8:
				$error = 'Malformed UTF-8 characters, possibly incorrectly encoded.';
				break;
			// PHP >= 5.5.0 .
			case JSON_ERROR_RECURSION:
				$error = 'One or more recursive references in the value to be encoded.';
				break;
			// PHP >= 5.5.0 .
			case JSON_ERROR_INF_OR_NAN:
				$error = 'One or more NAN or INF values in the value to be encoded.';
				break;
			case JSON_ERROR_UNSUPPORTED_TYPE:
				$error = 'A value of a type that cannot be encoded was given.';
				break;
			default:
				$error = 'Unknown JSON error occured.';
				break;
		}

		if ( '' !== $error ) {
			// throw the Exception or exit // or whatever :) .
			exit( esc_html( $error ) );
		}
		// everything is OK .
		return $result;
	}
}
if ( ! function_exists( 'wps_rma_standard_check_multistep' ) ) {
	/** Check multistep to show */
	function wps_rma_standard_check_multistep() {
		$bool               = false;
		$wps_standard_check = get_option( 'wps_rma_plugin_standard_multistep_done', false );
		if ( ! empty( $wps_standard_check ) ) {
			$bool = true;
		}
		$check_refund   = get_option( 'mwb_rma_refund_enable', false );
		$check_refund2  = get_option( 'mwb_wrma_return_enable', false );
		$check_exchange = get_option( 'mwb_rma_exchange_enable', false );
		if ( $check_refund || $check_exchange || $check_refund2 ) {
			$bool = true;
		}
		$bool = apply_filters( 'wps_standard_multistep_done', $bool );
		return $bool;
	}
}
if ( ! function_exists( 'wps_rma_order_number' ) ) {
	/**
	 * Return the correct order number
	 *
	 * @param int $order_id .
	 * @return $order_id
	 */
	function wps_rma_order_number( $order_id ) {
		$active_plugins = get_option( 'active_plugins', array() );
		if ( in_array( 'woocommerce-sequential-order-numbers-pro/woocommerce-sequential-order-numbers-pro.php', $active_plugins, true ) ) {
			if ( OrderUtil::custom_orders_table_usage_is_enabled() ) {
				// HPOS usage is enabled.
				$order = wc_get_order( $order_id );
				$val   = $order->get_meta( '_order_number_formatted' );
			} else {
				// Traditional CPT-based orders are in use.
				$val = get_post_meta( $order_id, '_order_number_formatted', true );
			}
			if ( ! empty( $val ) ) {
				$order_id = $val;
			}
		} elseif ( in_array( 'wt-woocommerce-sequential-order-numbers/wt-advanced-order-number.php', $active_plugins, true ) ) {
			if ( OrderUtil::custom_orders_table_usage_is_enabled() ) {
				// HPOS usage is enabled.
				$order = wc_get_order( $order_id );
				$val   = $order->get_meta( '_order_number' );
			} else {
				// Traditional CPT-based orders are in use.
				$val = get_post_meta( $order_id, '_order_number', true );
			}
			if ( ! empty( $val ) ) {
				$order_id = $val;
			}
		}
		return $order_id;
	}
}

if ( ! function_exists( 'wps_rma_css_and_js_load_page' ) ) {
	/**
	 * Css and js file load
	 */
	function wps_rma_css_and_js_load_page() {
		$load_flag         = false;
		$return_page_id    = get_option( 'wps_rma_return_request_form_page_id' );
		$order_msg_page_id = get_option( 'wps_rma_view_order_msg_page_id' );
		$exchange_page_id  = get_option( 'wps_rma_exchange_req_page' );
		$cancel_page_id    = get_option( 'wps_rma_cancel_req_page' );
		$guest_page_id     = get_option( 'wps_rma_guest_form_page' );

		if ( has_filter( 'wpml_object_id' ) ) {
			$return_page_id0    = apply_filters( 'wpml_object_id', $return_page_id, 'page', false, ICL_LANGUAGE_CODE );
			$order_msg_page_id0 = apply_filters( 'wpml_object_id', $order_msg_page_id, 'page', false, ICL_LANGUAGE_CODE );
			$exchange_page_id0  = apply_filters( 'wpml_object_id', $exchange_page_id, 'page', false, ICL_LANGUAGE_CODE );
			$cancel_page_id0    = apply_filters( 'wpml_object_id', $cancel_page_id, 'page', false, ICL_LANGUAGE_CODE );
			$guest_page_id0     = apply_filters( 'wpml_object_id', $guest_page_id, 'page', false, ICL_LANGUAGE_CODE );
		}
		if ( is_order_received_page() || is_account_page() || ( is_page( $return_page_id ) || is_page( $order_msg_page_id ) || is_page( $exchange_page_id ) || is_page( $cancel_page_id ) || is_page( $guest_page_id ) ) || ( has_filter( 'wpml_object_id' ) && ( is_page( $return_page_id0 ) || is_page( $order_msg_page_id0 ) || is_page( $exchange_page_id0 ) || is_page( $cancel_page_id0 ) || is_page( $guest_page_id0 ) ) ) ) {
			$load_flag = true;
		} elseif ( WC()->session && WC()->session->get( 'wps_wrma_exchange' ) && ( is_shop() || is_product() ) ) {
			$load_flag = true;
		}
		return apply_filters( 'wps_rma_css_and_js_load_page', $load_flag );
	}
}

if ( ! function_exists( 'wps_rma_generate_random_filename' ) ) {
	/**
	 * Generate a random string of specified length.
	 *
	 * @param string $extension .
	 * @param int    $length .
	 */
	function wps_rma_generate_random_filename( $extension = 'jpg', $length = 10 ) {
		$random_string = bin2hex( random_bytes( $length / 2 ) );

		// Ensure the extension is properly formatted.
		$extension = ltrim( $extension, '.' );

		// Return the full filename with the extension.
		return $random_string . '.' . $extension;
	}
}

if ( ! function_exists( 'wps_rma_allowed_attachment_extensions' ) ) {
	/**
	 * File extensions accepted for refund and exchange request attachments.
	 *
	 * These match the MIME types the request form JS accepts (image/png, image/jpeg,
	 * video/mp4, video/webm, video/ogg, video/quicktime, video/x-msvideo).
	 *
	 * @return array
	 */
	function wps_rma_allowed_attachment_extensions() {
		$extensions = array( 'png', 'jpg', 'jpeg', 'mp4', 'webm', 'ogg', 'ogv', 'mov', 'avi' );
		return apply_filters( 'wps_rma_allowed_attachment_extensions', $extensions );
	}
}

if ( ! function_exists( 'wps_rma_is_valid_attachment_file' ) ) {
	/**
	 * Check that an uploaded file's real content matches an allowed type.
	 *
	 * @param string $tmp_path Path of the uploaded temporary file.
	 * @param string $name     Original file name sent by the browser.
	 * @return bool
	 */
	function wps_rma_is_valid_attachment_file( $tmp_path, $name ) {
		if ( empty( $tmp_path ) || ! is_uploaded_file( $tmp_path ) ) {
			return false;
		}
		$check = wp_check_filetype_and_ext( $tmp_path, $name );
		if ( empty( $check['ext'] ) || empty( $check['type'] ) ) {
			return false;
		}
		return in_array( strtolower( $check['ext'] ), wps_rma_allowed_attachment_extensions(), true );
	}
}

if ( ! function_exists( 'wps_rma_set_attachment_file_permissions' ) ) {
	/**
	 * Make a stored attachment readable by the web server.
	 *
	 * Uploaded temp files are created with 0600, and a rename keeps that mode, so the
	 * file is served as 403 unless the mode is reset after the move.
	 *
	 * @param string $path Absolute path of the stored attachment.
	 * @return bool
	 */
	function wps_rma_set_attachment_file_permissions( $path ) {
		global $wp_filesystem;

		if ( empty( $path ) || ! file_exists( $path ) ) {
			return false;
		}
		$mode = defined( 'FS_CHMOD_FILE' ) ? FS_CHMOD_FILE : ( ( fileperms( ABSPATH . 'index.php' ) & 0777 ) | 0644 );

		if ( @chmod( $path, $mode ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.file_system_operations_chmod
			return true;
		}
		if ( $wp_filesystem && $wp_filesystem->chmod( $path, $mode ) ) {
			return true;
		}
		if ( function_exists( 'wc_get_logger' ) ) {
			wc_get_logger()->error(
				sprintf( 'Could not set permissions %s on attachment %s; it may return 403 Forbidden.', decoct( $mode ), $path ),
				array( 'source' => 'woo-refund-and-exchange-lite' )
			);
		}
		return false;
	}
}

if ( ! function_exists( 'wps_rma_is_wallet_plugin_activated' ) ) {
	/**
	 * Use to know if the Wallet System for WooCommerce plugin is installed and activated
	 *
	 * @return bool
	 */
	function wps_rma_is_wallet_plugin_activated() {

		$active_plugins = (array) apply_filters( 'active_plugins', get_option( 'active_plugins', array() ) );

		$has_wps_wallet = in_array(
			'wallet-system-for-woocommerce/wallet-system-for-woocommerce.php',
			$active_plugins,
			true
		);

		// Wallet System for WooCommerce Compatibility.
		if ( $has_wps_wallet ) {
			$file = WP_PLUGIN_DIR . '/wallet-system-for-woocommerce/includes/class-wallet-system-for-woocommerce.php';
			if ( file_exists( $file ) ) {
				return true;
			}
		}
		return false;
	}
}

if ( ! function_exists( 'wps_rma_is_terrawallet_plugin_activated' ) ) {
	/**
	 * Use to know if the Terra Wallet for woocommerce plugin is installed and activated
	 */
	function wps_rma_is_terrawallet_plugin_activated() {
		return function_exists( 'woo_wallet' );
	}
}

if ( ! function_exists( 'wps_rma_get_item_refund_taxes' ) ) {
	/**
	 * Per-rate tax of an order item for the refunded quantity, keyed by tax rate ID.
	 *
	 * @param WC_Order_Item_Product $item       Order item.
	 * @param int                   $refund_qty Quantity being refunded.
	 * @param bool                  $use_total  Use the after-coupon tax instead of the subtotal tax.
	 * @return array
	 */
	function wps_rma_get_item_refund_taxes( $item, $refund_qty, $use_total = false ) {
		$taxes      = $item->get_taxes();
		$rate_taxes = $use_total ? $taxes['total'] : $taxes['subtotal'];
		$item_qty   = max( 1, (int) $item->get_quantity() );
		$refund_tax = array();
		foreach ( (array) $rate_taxes as $rate_id => $tax ) {
			if ( '' !== $tax ) {
				$refund_tax[ $rate_id ] = wc_format_decimal( (float) $tax * $refund_qty / $item_qty );
			}
		}
		return $refund_tax;
	}
}

// -------------------------------------------------------------------------
// WPS-8378: EU Withdrawal helper functions
// -------------------------------------------------------------------------

if ( ! function_exists( 'wps_rma_eu_withdrawal_in_window' ) ) {
	/**
	 * Check whether an order is still within the EU withdrawal window.
	 *
	 * @param WC_Order $order      WooCommerce order object.
	 * @return bool
	 */
	function wps_rma_eu_withdrawal_in_window( $order ) {
		$days       = max( 1, (int) get_option( 'wps_rma_eu_withdrawal_window_days', 14 ) );
		$date_basis = get_option( 'wps_rma_eu_withdrawal_date_basis', 'order_date' );

		$timestamp = 0;
		if ( 'delivery_date' === $date_basis ) {
			$delivery_ts = (int) wps_rma_get_meta_data( $order->get_id(), 'wps_rma_delivery_date', true );
			if ( $delivery_ts > 0 ) {
				$timestamp = $delivery_ts;
			}
		}
		if ( 0 === $timestamp ) {
			$date = $order->get_date_created();
			if ( empty( $date ) ) {
				return false;
			}
			$timestamp = $date->getTimestamp();
		}

		$diff_days = ( time() - $timestamp ) / DAY_IN_SECONDS;
		return $diff_days <= $days;
	}
}

if ( ! function_exists( 'wps_rma_eu_withdrawal_eu_check' ) ) {
	/**
	 * Check whether the order's billing country qualifies for EU withdrawal rights.
	 * When the EU-only setting is off, all orders qualify.
	 *
	 * @param WC_Order $order WooCommerce order object.
	 * @return bool
	 */
	function wps_rma_eu_withdrawal_eu_check( $order ) {
		if ( 'on' !== get_option( 'wps_rma_eu_withdrawal_eu_only' ) ) {
			return true;
		}
		$eu_countries = array( 'AT', 'BE', 'BG', 'CY', 'CZ', 'DE', 'DK', 'EE', 'ES', 'FI', 'FR', 'GR', 'HR', 'HU', 'IE', 'IT', 'LT', 'LU', 'LV', 'MT', 'NL', 'PL', 'PT', 'RO', 'SE', 'SI', 'SK' );
		return in_array( $order->get_billing_country(), $eu_countries, true );
	}
}

if ( ! function_exists( 'wps_rma_eu_withdrawal_button_url' ) ) {
	/**
	 * Build the URL for the EU withdrawal button (links to the form page with order context).
	 *
	 * @param int $order_id WooCommerce order ID.
	 * @return string URL or empty string when no form page is set.
	 */
	function wps_rma_eu_withdrawal_button_url( $order_id ) {
		$page_id = get_option( 'wps_rma_eu_withdrawal_page_id' );
		if ( empty( $page_id ) ) {
			return '';
		}
		$url = get_permalink( $page_id );
		$url = add_query_arg( 'order_id', $order_id, $url );
		return wp_nonce_url( $url, 'wps_rma_eu_withdrawal_btn_' . $order_id, 'wps_rma_ew_nonce' );
	}
}

// =============================================================================
// WPS-8379: Guest Returns — rate-limiting and token helpers
// =============================================================================

if ( ! function_exists( 'wps_rma_guest_return_check_rate_limit' ) ) {
	/**
	 * Check whether the current IP is within the allowed lookup attempts per hour.
	 * Increments the counter on each call; returns false when the limit is exceeded.
	 *
	 * @return bool True when the request is allowed, false when rate-limited.
	 */
	function wps_rma_guest_return_check_rate_limit() {
		$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$key   = 'wps_rma_gr_rl_' . md5( $ip );
		$limit = (int) apply_filters( 'wps_rma_guest_return_rate_limit', 5 );
		$count = (int) get_transient( $key );

		if ( $count >= $limit ) {
			return false;
		}

		set_transient( $key, $count + 1, HOUR_IN_SECONDS );
		return true;
	}
}

if ( ! function_exists( 'wps_rma_guest_return_create_token' ) ) {
	/**
	 * Generate a 40-character alphanumeric one-time token, store it as a 24-hour
	 * transient keyed to the given order and billing email, then return the token.
	 *
	 * @param int    $order_id      WooCommerce order ID.
	 * @param string $billing_email Billing email address (used for verification on issue).
	 * @return string The generated token.
	 */
	function wps_rma_guest_return_create_token( $order_id, $billing_email ) {
		$token = wp_generate_password( 40, false, false );
		set_transient(
			'wps_rma_grt_' . $token,
			array(
				'order_id' => (int) $order_id,
				'email'    => sanitize_email( $billing_email ),
			),
			24 * HOUR_IN_SECONDS
		);
		return $token;
	}
}

if ( ! function_exists( 'wps_rma_guest_return_verify_token' ) ) {
	/**
	 * Verify a guest return token and return its payload.
	 *
	 * @param string $token Raw token from URL/form.
	 * @return array|false Array with 'order_id' and 'email' on success, false otherwise.
	 */
	function wps_rma_guest_return_verify_token( $token ) {
		if ( empty( $token ) ) {
			return false;
		}
		// Strip anything that is not alphanumeric to prevent transient-key injection.
		$token = preg_replace( '/[^a-zA-Z0-9]/', '', (string) $token );
		if ( 40 !== strlen( $token ) ) {
			return false;
		}
		$data = get_transient( 'wps_rma_grt_' . $token );
		return is_array( $data ) ? $data : false;
	}
}

if ( ! function_exists( 'wps_rma_guest_return_consume_token' ) ) {
	/**
	 * Invalidate a guest return token so it cannot be reused.
	 *
	 * @param string $token Raw token.
	 */
	function wps_rma_guest_return_consume_token( $token ) {
		$token = preg_replace( '/[^a-zA-Z0-9]/', '', (string) $token );
		if ( ! empty( $token ) ) {
			delete_transient( 'wps_rma_grt_' . $token );
		}
	}
}

// =============================================================================
// #197: Spam protection helpers for non-AJAX form submissions
// (EU withdrawal form, guest return shortcode).
// =============================================================================

if ( ! function_exists( 'wps_rma_post_form_honeypot_ok' ) ) {
	/**
	 * Returns true when the honeypot field is absent or empty (not filled by a bot).
	 *
	 * @param string $value Posted honeypot value ('' when the field was not posted).
	 * @return bool
	 */
	function wps_rma_post_form_honeypot_ok( $value = '' ) {
		return '' === (string) $value;
	}
}

if ( ! function_exists( 'wps_rma_post_form_verify_turnstile' ) ) {
	/**
	 * Verifies the Cloudflare Turnstile token when configured.
	 * Returns true when Turnstile is not configured (opt-in).
	 *
	 * @param string $token Posted cf-turnstile-response value.
	 * @return bool
	 */
	function wps_rma_post_form_verify_turnstile( $token = '' ) {
		$secret = get_option( 'wps_rma_turnstile_secret_key', '' );
		if ( empty( $secret ) ) {
			return true;
		}
		$token = sanitize_text_field( (string) $token );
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
}

if ( ! function_exists( 'wps_rma_check_spam_post_form' ) ) {
	/**
	 * Run spam checks for a standard (non-AJAX) form POST.
	 * Checks: form nonce, spam protection enabled, honeypot, rate-limit, Turnstile.
	 *
	 * @param string $rate_key     Unique suffix for the rate-limit transient key.
	 * @param string $nonce_field  Name of the form's nonce field.
	 * @param string $nonce_action Nonce action of the form.
	 * @return true|\WP_Error True on pass; WP_Error with human-readable message on failure.
	 */
	function wps_rma_check_spam_post_form( $rate_key, $nonce_field, $nonce_action ) {
		// The spam fields are only read from a form whose nonce is valid.
		if ( ! isset( $_POST[ $nonce_field ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce_field ] ) ), $nonce_action ) ) {
			return new WP_Error( 'nonce', esc_html__( 'Your session has expired. Please reload the page and try again.', 'woo-refund-and-exchange-lite' ) );
		}
		if ( 'on' !== get_option( 'wps_rma_spam_protection_enable', 'on' ) ) {
			return true;
		}
		$honeypot = isset( $_POST['wps_rma_hp'] ) ? sanitize_text_field( wp_unslash( $_POST['wps_rma_hp'] ) ) : '';
		if ( ! wps_rma_post_form_honeypot_ok( $honeypot ) ) {
			return new WP_Error( 'honeypot', esc_html__( 'Spam detected. Please try again.', 'woo-refund-and-exchange-lite' ) );
		}
		$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$key   = 'wps_rma_pf_rl_' . md5( $ip . '_' . $rate_key );
		$limit = max( 1, (int) get_option( 'wps_rma_spam_rate_limit', 10 ) );
		$count = (int) get_transient( $key );
		if ( $count >= $limit ) {
			return new WP_Error( 'rate_limit', esc_html__( 'Too many requests. Please wait before submitting again.', 'woo-refund-and-exchange-lite' ) );
		}
		set_transient( $key, $count + 1, HOUR_IN_SECONDS );
		$token = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : '';
		if ( ! wps_rma_post_form_verify_turnstile( $token ) ) {
			return new WP_Error( 'turnstile', esc_html__( 'Security challenge failed. Please complete the CAPTCHA.', 'woo-refund-and-exchange-lite' ) );
		}
		return true;
	}
}

if ( ! function_exists( 'wps_rma_spam_form_fields_html' ) ) {
	/**
	 * Output the honeypot and optional Turnstile widget for a standard HTML form.
	 * Call inside any <form> that needs spam protection.
	 */
	function wps_rma_spam_form_fields_html() {
		if ( 'on' !== get_option( 'wps_rma_spam_protection_enable', 'on' ) ) {
			return;
		}
		?>
		<div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
			<label for="wps_rma_hp"><?php esc_html_e( 'Leave this field empty', 'woo-refund-and-exchange-lite' ); ?></label>
			<input type="text" id="wps_rma_hp" name="wps_rma_hp" value="" tabindex="-1" autocomplete="off">
		</div>
		<?php
		$ts_site_key = get_option( 'wps_rma_turnstile_site_key', '' );
		if ( ! empty( $ts_site_key ) ) {
			// #235: These forms live on pages outside the default asset list, so load the
			// Turnstile API wherever the widget is printed (output in the footer).
			wp_enqueue_script(
				'wps-rma-turnstile',
				'https://challenges.cloudflare.com/turnstile/v0/api.js',
				array(),
				null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
				true
			);
			echo '<div class="cf-turnstile wps-rma-turnstile" data-sitekey="' . esc_attr( $ts_site_key ) . '"></div>';
		}
	}
}

if ( ! function_exists( 'wps_rma_save_guest_form_attachments' ) ) {
	/**
	 * Process uploaded files from a guest form and save them to order attachment meta.
	 *
	 * @param int    $order_id     WooCommerce order ID.
	 * @param string $field_name   The file input name attribute.
	 * @param string $nonce_field  Name of the form's nonce field.
	 * @param string $nonce_action Nonce action of the form.
	 * @return bool True if at least one file was saved.
	 */
	function wps_rma_save_guest_form_attachments( $order_id, $field_name, $nonce_field, $nonce_action ) {
		if ( ! isset( $_POST[ $nonce_field ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce_field ] ) ), $nonce_action ) ) {
			return false;
		}
		if ( empty( $_FILES[ $field_name ]['tmp_name'] ) ) {
			return false;
		}

		global $wp_filesystem;
		if ( ! function_exists( 'WP_Filesystem' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}
		WP_Filesystem();

		$directory = ABSPATH . 'wp-content/attachment';
		if ( ! file_exists( $directory ) ) {
			wp_mkdir_p( $directory, 0755, true );
		}

		$allowed_types = function_exists( 'wps_rma_allowed_attachment_extensions' ) ? wps_rma_allowed_attachment_extensions() : array( 'jpg', 'jpeg', 'png', 'mp4', 'webm' );
		$saved_files   = array();
		$count         = count( (array) $_FILES[ $field_name ]['tmp_name'] );

		for ( $i = 0; $i < $count; $i++ ) {
			$tmp  = isset( $_FILES[ $field_name ]['tmp_name'][ $i ] ) ? sanitize_text_field( wp_unslash( $_FILES[ $field_name ]['tmp_name'][ $i ] ) ) : '';
			$name = isset( $_FILES[ $field_name ]['name'][ $i ] ) ? sanitize_file_name( $_FILES[ $field_name ]['name'][ $i ] ) : '';
			if ( empty( $tmp ) || empty( $name ) ) {
				continue;
			}
			$ext = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
			if ( ! in_array( $ext, $allowed_types, true ) ) {
				continue;
			}
			if ( function_exists( 'wps_rma_is_valid_attachment_file' ) && ! wps_rma_is_valid_attachment_file( $tmp, $name ) ) {
				continue;
			}
			$file_name   = function_exists( 'wps_rma_generate_random_filename' ) ? wps_rma_generate_random_filename( $ext ) : wp_generate_password( 12, false ) . '.' . $ext;
			$target_path = $directory . '/' . sanitize_file_name( $file_name );
			if ( $wp_filesystem->move( $tmp, $target_path, true ) ) {
				if ( function_exists( 'wps_rma_set_attachment_file_permissions' ) ) {
					wps_rma_set_attachment_file_permissions( $target_path );
				}
				$saved_files[] = $file_name;
			}
		}

		if ( empty( $saved_files ) ) {
			return false;
		}

		$existing                   = wps_rma_get_meta_data( $order_id, 'wps_rma_return_attachment', true );
		$date                       = gmdate( 'd-m-Y' );
		$updated                    = is_array( $existing ) ? $existing : array();
		$updated[ $date ]['files']  = $saved_files;
		$updated[ $date ]['status'] = 'pending';
		wps_rma_update_meta_data( $order_id, 'wps_rma_return_attachment', $updated );
		return true;
	}
}

if ( ! function_exists( 'wps_rma_normalize_policies_setting' ) ) {
	/**
	 * Normalize the saved policy rules (#231).
	 *
	 * A rule saved without the "Refund / Exchange" or "InCase" dropdown value caused
	 * "Undefined array key row_functionality" warnings on the Order Received / View Order
	 * pages and on the admin Policies page. Missing values default to "refund" / "incase",
	 * and incomplete rules (no policy chosen) are ignored.
	 *
	 * Hooked to `option_policies_setting_option` so every reader (Lite and Pro) gets clean data.
	 *
	 * @param mixed $setting Saved option value.
	 * @return mixed
	 */
	function wps_rma_normalize_policies_setting( $setting ) {
		if ( ! is_array( $setting ) || ! isset( $setting['wps_rma_setting'] ) || ! is_array( $setting['wps_rma_setting'] ) ) {
			return $setting;
		}
		foreach ( $setting['wps_rma_setting'] as $index => $rule ) {
			if ( ! is_array( $rule ) || empty( $rule['row_policy'] ) ) {
				unset( $setting['wps_rma_setting'][ $index ] );
				continue;
			}
			if ( empty( $rule['row_functionality'] ) ) {
				$setting['wps_rma_setting'][ $index ]['row_functionality'] = 'refund';
			}
			if ( empty( $rule['incase_functionality'] ) ) {
				$setting['wps_rma_setting'][ $index ]['incase_functionality'] = 'incase';
			}
		}
		return $setting;
	}
	add_filter( 'option_policies_setting_option', 'wps_rma_normalize_policies_setting' );
}
