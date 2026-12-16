<?php
/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link  https://wpswings.com/
 * @since 1.0.0
 *
 * @package    woo-refund-and-exchange-lite
 * @subpackage woo-refund-and-exchange-lite/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    woo-refund-and-exchange-lite
 * @subpackage woo-refund-and-exchange-lite/includes
 */
class Woo_Refund_And_Exchange_Lite {


	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since 1.0.0
	 * @var   Woo_Refund_And_Exchange_Lite_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since 1.0.0
	 * @var   string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since 1.0.0
	 * @var   string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * The current version of the plugin.
	 *
	 * @since 1.0.0
	 * @var   string    $wrael_onboard    To initializsed the object of class onboard.
	 */
	protected $wrael_onboard;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area,
	 * the public-facing side of the site and common side of the site.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {

		if ( defined( 'WOO_REFUND_AND_EXCHANGE_LITE_VERSION' ) ) {

			$this->version = WOO_REFUND_AND_EXCHANGE_LITE_VERSION;
		} else {

			$this->version = '4.7.0';
		}

		$this->plugin_name = 'return-refund-and-exchange-for-woocommerce';

		$this->woo_refund_and_exchange_lite_dependencies();
		$this->woo_refund_and_exchange_lite_locale();
		if ( is_admin() ) {
			$this->woo_refund_and_exchange_lite_admin_hooks();
		} else {
			$this->woo_refund_and_exchange_lite_public_hooks();
		}
		$this->woo_refund_and_exchange_lite_common_hooks();

		$this->woo_refund_and_exchange_lite_api_hooks();
	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - Woo_Refund_And_Exchange_Lite_Loader. Orchestrates the hooks of the plugin.
	 * - Woo_Refund_And_Exchange_Lite_i18n. Defines internationalization functionality.
	 * - Woo_Refund_And_Exchange_Lite_Admin. Defines all hooks for the admin area.
	 * - Woo_Refund_And_Exchange_Lite_Common. Defines all hooks for the common area.
	 * - Woo_Refund_And_Exchange_Lite_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since 1.0.0
	 */
	private function woo_refund_and_exchange_lite_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		include_once plugin_dir_path( __DIR__ ) . 'includes/class-woo-refund-and-exchange-lite-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		include_once plugin_dir_path( __DIR__ ) . 'includes/class-woo-refund-and-exchange-lite-i18n.php';

		if ( is_admin() ) {

			// The class responsible for defining all actions that occur in the admin area.
			include_once plugin_dir_path( __DIR__ ) . 'admin/class-woo-refund-and-exchange-lite-admin.php';
			include_once plugin_dir_path( __DIR__ ) . 'includes/class-woo-refund-and-exchange-lite-talk-to-expert-form.php';

			// The class responsible for on-boarding steps for plugin.
			if ( is_dir( plugin_dir_path( __DIR__ ) . 'onboarding' ) && ! class_exists( 'Woo_Refund_And_Exchange_Lite_Onboarding_Steps' ) ) {
				include_once plugin_dir_path( __DIR__ ) . 'includes/class-woo-refund-and-exchange-lite-onboarding-steps.php';
			}

			if ( class_exists( 'Woo_Refund_And_Exchange_Lite_Onboarding_Steps' ) ) {
				$wrael_onboard_steps = new Woo_Refund_And_Exchange_Lite_Onboarding_Steps();
			}
		} else {

			// The class responsible for defining all actions that occur in the public-facing side of the site.
			include_once plugin_dir_path( __DIR__ ) . 'public/class-woo-refund-and-exchange-lite-public.php';

		}

		include_once plugin_dir_path( __DIR__ ) . 'package/rest-api/class-woo-refund-and-exchange-lite-rest-api.php';

		/**
		 * This class responsible for defining common functionality
		 * of the plugin.
		 */
		include_once plugin_dir_path( __DIR__ ) . 'common/class-woo-refund-and-exchange-lite-common.php';

		$this->loader = new Woo_Refund_And_Exchange_Lite_Loader();
	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the Woo_Refund_And_Exchange_Lite_I18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since 1.0.0
	 */
	private function woo_refund_and_exchange_lite_locale() {

		$plugin_i18n = new Woo_Refund_And_Exchange_Lite_I18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );
	}

	/**
	 * Define the name of the hook to save admin notices for this plugin.
	 *
	 * @since 1.0.0
	 */
	private function wps_saved_notice_hook_name() {
		$wps_plugin_name                            = ! empty( explode( '/', plugin_basename( __FILE__ ) ) ) ? explode( '/', plugin_basename( __FILE__ ) )[0] : '';
		$wps_plugin_settings_saved_notice_hook_name = $wps_plugin_name . '_settings_saved_notice';
		return $wps_plugin_settings_saved_notice_hook_name;
	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since 1.0.0
	 */
	private function woo_refund_and_exchange_lite_admin_hooks() {
		$wrael_plugin_admin      = new Woo_Refund_And_Exchange_Lite_Admin( $this->wrael_get_plugin_name(), $this->wrael_get_version() );
		$wrael_talk_to_expert    = new Woo_Refund_And_Exchange_Lite_Talk_To_Expert_Form();

		$this->loader->add_action( 'admin_enqueue_scripts', $wrael_plugin_admin, 'wrael_admin_enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $wrael_plugin_admin, 'wrael_admin_enqueue_scripts' );

		// Add settings menu for Woo Refund And Exchange Lite.
		$this->loader->add_action( 'admin_menu', $wrael_plugin_admin, 'wrael_options_page' );
		$this->loader->add_action( 'admin_menu', $wrael_plugin_admin, 'wps_rma_remove_default_submenu', 50 );

		// All admin actions and filters after License Validation goes here.
		$this->loader->add_filter( 'wps_add_plugins_menus_array', $wrael_plugin_admin, 'wrael_admin_submenu_page', 15 );
		$this->loader->add_filter( 'wrael_general_settings_array', $wrael_plugin_admin, 'wrael_admin_general_settings_page', 10 );

		// Saving tab settings.
		$this->loader->add_action( 'wps_rma_settings_saved_notice', $wrael_plugin_admin, 'wrael_admin_save_tab_settings' );

		// Developer's Hook Listing.
		$this->loader->add_action( 'wrael_developer_admin_hooks_array', $wrael_plugin_admin, 'wps_developer_admin_hooks_listing' );
		$this->loader->add_action( 'wrael_developer_public_hooks_array', $wrael_plugin_admin, 'wps_developer_public_hooks_listing' );

		// Register settings.
		$this->loader->add_filter( 'wps_rma_refund_settings_array', $wrael_plugin_admin, 'wps_rma_refund_settings_page', 10 );
		$this->loader->add_filter( 'wps_rma_order_message_settings_array', $wrael_plugin_admin, 'wps_rma_order_message_settings_page', 10 );
		$this->loader->add_filter( 'wps_rma_api_settings_array', $wrael_plugin_admin, 'wps_rma_api_settings_page', 10 );

		// Add metaboxes.
		$this->loader->add_action( 'add_meta_boxes', $wrael_plugin_admin, 'wps_wrma_add_metaboxes' );

		// #204: Save EU withdrawal delivery date from meta box.
		// #234: woocommerce_process_shop_order_meta fires for both HPOS and posts order screens; hooking
		// woocommerce_update_order as well made the meta save re-trigger itself endlessly on HPOS.
		$this->loader->add_action( 'woocommerce_process_shop_order_meta', $wrael_plugin_admin, 'wps_rma_save_delivery_date', 10, 1 );

		// Bulk approve/reject on the RMA request list table.
		$this->loader->add_filter( 'wps_rma_lite_request_bulk_option', $wrael_plugin_admin, 'wps_rma_lite_request_bulk_option' );
		$this->loader->add_action( 'wps_rma_lite_process_bulk_request_action', $wrael_plugin_admin, 'wps_rma_lite_process_bulk_request_action', 10, 2 );

		// Refund without return: never restock a kept item (priority 20 to override the pro auto-restock).
		$this->loader->add_filter( 'wps_rma_auto_restock_item_refund', $wrael_plugin_admin, 'wps_rma_keep_item_no_restock', 20, 2 );

		// Ajax hooks.
		$this->loader->add_action( 'wp_ajax_wps_rma_return_req_approve', $wrael_plugin_admin, 'wps_rma_return_req_approve' );
		$this->loader->add_action( 'wp_ajax_wps_rma_return_req_cancel', $wrael_plugin_admin, 'wps_rma_return_req_cancel' );
		$this->loader->add_action( 'wp_ajax_wps_rma_manage_stock', $wrael_plugin_admin, 'wps_rma_manage_stock' );
		$this->loader->add_action( 'wp_ajax_wps_rma_api_secret_key', $wrael_plugin_admin, 'wps_rma_api_secret_key' );
		$this->loader->add_action( 'wp_ajax_' . Woo_Refund_And_Exchange_Lite_Talk_To_Expert_Form::AJAX_ACTION, $wrael_talk_to_expert, 'wrael_handle_ajax_submission' );

		// Save policies setting.
		$this->loader->add_action( 'wps_rma_settings_saved_notice', $wrael_plugin_admin, 'wps_rma_save_policies_setting' );

		$this->loader->add_action( 'wp_ajax_wps_rma_refund_amount', $wrael_plugin_admin, 'wps_rma_refund_amount' );

		$this->loader->add_action( 'admin_menu', $wrael_plugin_admin, 'wps_rma_lite_admin_menus' );

		$pro_version = null;
		$pro_slug    = 'woocommerce-rma-for-return-refund-and-exchange/mwb-woocommerce-rma.php';
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		$all_plugins   = get_plugins();
		if ( isset( $all_plugins[ $pro_slug ] ) ) {
			$pro_version = $all_plugins[ $pro_slug ]['Version'];
		}

		if ( ( is_null( $pro_version ) || ( $pro_version > '5.0.9' || ( ! is_plugin_active( $pro_slug ) && $pro_version <= '5.0.9' ) ) ) ) {

			// pro setting register
			// Setting addon in the lite start.
			$this->loader->add_filter( 'wps_rma_plugin_admin_settings_tabs_addon_before', $wrael_plugin_admin, 'wps_rma_plugin_admin_settings_tabs_addon_before', 10 );
			$this->loader->add_filter( 'wps_rma_plugin_admin_settings_tabs_addon_after', $wrael_plugin_admin, 'wps_rma_plugin_admin_settings_tabs_addon_after', 10 );

			$this->loader->add_filter( 'wps_rma_refund_setting_extend', $wrael_plugin_admin, 'wps_rma_refund_setting_extend', 10 );

			$this->loader->add_filter( 'wps_rma_exchange_settings_array', $wrael_plugin_admin, 'wps_rma_exchange_settings_array', 10 );

			$this->loader->add_filter( 'wps_rma_general_setting_extend', $wrael_plugin_admin, 'wps_rma_general_setting_extend', 10 );

			$this->loader->add_filter( 'wps_rma_cancel_settings_array', $wrael_plugin_admin, 'wps_rma_cancel_settings_array', 10 );

			$this->loader->add_filter( 'wps_rma_wallet_settings_array', $wrael_plugin_admin, 'wps_rma_wallet_settings_array', 10 );

			$this->loader->add_filter( 'wps_rma_refund_appearance_setting_extend', $wrael_plugin_admin, 'wps_rma_refund_appearance_setting_extend', 10 );

			$this->loader->add_filter( 'wps_rma_order_message_setting_extend', $wrael_plugin_admin, 'wps_rma_order_message_setting_extend', 10 );

			$this->loader->add_filter( 'wps_rma_sms_notification_settings_array', $wrael_plugin_admin, 'wps_rma_sms_notification_settings_array', 10 );

			$this->loader->add_filter( 'wps_rma_whatsapp_notification_settings_array', $wrael_plugin_admin, 'wps_rma_whatsapp_notification_settings_array', 10 );

			if ( is_plugin_active( $pro_slug ) ) {

				$this->loader->add_action( 'wps_rma_setting_extend_column5', $wrael_plugin_admin, 'wps_rma_setting_extend_column5' );
				$this->loader->add_action( 'wps_rma_setting_extend_show_column5', $wrael_plugin_admin, 'wps_rma_setting_extend_show_column5', 10, 2 );
			}

			$this->loader->add_action( 'wps_rma_setting_extend_show_column1', $wrael_plugin_admin, 'wps_rma_setting_extend_show_column1' );
			$this->loader->add_action( 'wps_rma_setting_extend_show_column3', $wrael_plugin_admin, 'wps_rma_setting_extend_show_column3', 10 );
			$this->loader->add_action( 'wps_rma_setting_extend_column1', $wrael_plugin_admin, 'wps_rma_setting_extend_column1', 10 );
			$this->loader->add_action( 'wps_rma_setting_extend_column3', $wrael_plugin_admin, 'wps_rma_setting_extend_column3' );
		}

		$this->loader->add_action( 'admin_init', $wrael_plugin_admin, 'wps_rma_set_cron_for_plugin_notification' );
		$this->loader->add_action( 'admin_init', $wrael_plugin_admin, 'wrael_maybe_dismiss_layout_notice' );

		// SLA: schedule hourly cron, bind callback, register dashboard widget.
		$this->loader->add_action( 'admin_init', $wrael_plugin_admin, 'wps_rma_register_sla_cron' );
		$this->loader->add_action( 'wps_rma_sla_hourly_check', $wrael_plugin_admin, 'wps_rma_sla_cron_callback' );
		$this->loader->add_action( 'wp_dashboard_setup', $wrael_plugin_admin, 'wps_rma_sla_dashboard_widget_setup' );
		$this->loader->add_action( 'wps_wgm_check_for_notification_update', $wrael_plugin_admin, 'wps_rma_save_banner_info' );
		$this->loader->add_action( 'wp_ajax_wps_rma_dismiss_notice_banner', $wrael_plugin_admin, 'wps_rma_dismiss_notice_banner_callback' );

		// Export refund orders button and handler.
		$this->loader->add_action( 'restrict_manage_posts', $wrael_plugin_admin, 'wps_rma_add_export_refund_button' );
		$this->loader->add_action( 'woocommerce_order_list_table_restrict_manage_orders', $wrael_plugin_admin, 'wps_rma_add_export_refund_button' );
		$this->loader->add_action( 'admin_init', $wrael_plugin_admin, 'wps_rma_handle_export_refund_orders' );

		// WPS-8385: Request log CSV export handler.
		$this->loader->add_action( 'admin_init', $wrael_plugin_admin, 'wps_rma_handle_export_request_log' );

		// WPS-8386: Spam protection settings.
		$this->loader->add_filter( 'wps_rma_general_setting_extend', $wrael_plugin_admin, 'wps_rma_spam_protection_settings' );

		// WPS-8378: EU Withdrawal settings tab.
		$this->loader->add_filter( 'wps_rma_eu_withdrawal_settings_array', $wrael_plugin_admin, 'wps_rma_eu_withdrawal_settings_array', 10 );

		// WPS-8379: Guest Returns settings tab (#213).
		$this->loader->add_filter( 'wps_rma_guest_return_settings_array', $wrael_plugin_admin, 'wps_rma_guest_return_settings_array', 10 );
	}

	/**
	 * Register all of the hooks related to the common functionality
	 * of the plugin.
	 *
	 * @since 1.0.0
	 */
	private function woo_refund_and_exchange_lite_common_hooks() {
		$wrael_plugin_common = new Woo_Refund_And_Exchange_Lite_Common( $this->wrael_get_plugin_name(), $this->wrael_get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $wrael_plugin_common, 'wrael_common_enqueue_styles' );

		$this->loader->add_action( 'wp_enqueue_scripts', $wrael_plugin_common, 'wrael_common_enqueue_scripts' );
		$this->loader->add_action( 'admin_enqueue_scripts', $wrael_plugin_common, 'wrael_common_enqueue_scripts' );

		// license validation.
		$this->loader->add_action( 'wp_ajax_wps_rma_validate_license_key', $wrael_plugin_common, 'wps_rma_validate_license_key' );

		// Add the RMA Email.
		$this->loader->add_filter( 'woocommerce_email_classes', $wrael_plugin_common, 'wps_rma_woocommerce_emails' );

		// Notify customer when their email is blocked/unblocked from raising refund requests.
		$this->loader->add_action( 'update_option_wps_rma_refund_disable_specific_users', $wrael_plugin_common, 'wps_rma_refund_block_user_notify', 10, 2 );
		$this->loader->add_action( 'add_option_wps_rma_refund_disable_specific_users', $wrael_plugin_common, 'wps_rma_refund_block_user_notify_added', 10, 2 );

		// Save atachment on the refund request form.
		$this->loader->add_action( 'wp_ajax_wps_rma_return_upload_files', $wrael_plugin_common, 'wps_rma_order_return_attach_files' );
		$this->loader->add_action( 'wp_ajax_nopriv_wps_rma_return_upload_files', $wrael_plugin_common, 'wps_rma_order_return_attach_files' );

		// Save Return Request.
		$this->loader->add_action( 'wp_ajax_wps_rma_save_return_request', $wrael_plugin_common, 'wps_rma_save_return_request' );
		$this->loader->add_action( 'wp_ajax_nopriv_wps_rma_save_return_request', $wrael_plugin_common, 'wps_rma_save_return_request' );

		// Add custom order status.
		$this->loader->add_action( 'init', $wrael_plugin_common, 'wps_rma_register_custom_order_status' );
		$this->loader->add_filter( 'wc_order_statuses', $wrael_plugin_common, 'wps_rma_add_custom_order_status' );

		// add capabilities, priority must be after the initial role.
		$this->loader->add_action( 'init', $wrael_plugin_common, 'wps_rma_role_capability', 11 );

		// Send Emails.
		$this->loader->add_action( 'wps_rma_refund_req_email', $wrael_plugin_common, 'wps_rma_refund_req_email', 10 );

		// Multisite compatibility.
		$this->loader->add_action( 'wp_initialize_site', $wrael_plugin_common, 'wps_rma_plugin_on_create_blog', 900 );

		// Send Email.
		$this->loader->add_action( 'wps_rma_refund_req_accept_email', $wrael_plugin_common, 'wps_rma_refund_req_accept_email', 10 );
		$this->loader->add_action( 'wps_rma_refund_req_cancel_email', $wrael_plugin_common, 'wps_rma_refund_req_cancel_email', 10 );

		// Save ajax request for the plugin's multistep.
		$this->loader->add_action( 'wp_ajax_wps_standard_save_settings_filter', $wrael_plugin_common, 'wps_rma_standard_save_settings_filter' );
		$this->loader->add_action( 'wp_ajax_nopriv_wps_standard_save_settings_filter', $wrael_plugin_common, 'wps_rma_standard_save_settings_filter' );
		if ( self::is_enbale_usage_tracking() ) {
			$this->loader->add_action( 'wpswings_tracker_send_event', $wrael_plugin_common, 'wps_rma_tracker_send_event' );
		}
		// Used to remove the refund 0 amount .
		$this->loader->add_filter( 'woocommerce_order_query', $wrael_plugin_common, 'wps_rma_woocommerce_get_order_item_totals', 10, 2 );

		$this->loader->add_action( 'wp_ajax_wps_rma_cancel_return_request', $wrael_plugin_common, 'wps_rma_cancel_return_request_callback' );
		$this->loader->add_action( 'wp_ajax_nopriv_wps_rma_cancel_return_request', $wrael_plugin_common, 'wps_rma_cancel_return_request_callback' );

		// Handling of the Order Messages.
		$this->loader->add_action( 'wp_ajax_wps_rma_fetch_order_msgs', $wrael_plugin_common, 'wps_rma_fetch_order_msgs_callback' );
		$this->loader->add_action( 'wp_ajax_nopriv_wps_rma_fetch_order_msgs', $wrael_plugin_common, 'wps_rma_fetch_order_msgs_callback' );
		$this->loader->add_action( 'wp_ajax_wps_rma_send_order_msg', $wrael_plugin_common, 'wps_rma_send_order_msg_callback' );
		$this->loader->add_action( 'wp_ajax_nopriv_wps_rma_send_order_msg', $wrael_plugin_common, 'wps_rma_send_order_msg_callback' );
		$this->loader->add_action( 'wp_ajax_wps_rma_save_order_msg_contact', $wrael_plugin_common, 'wps_rma_save_order_msg_contact_callback' );

		// WPS-8378: EU Withdrawal submission handler and admin notification.
		$this->loader->add_action( 'wps_rma_eu_withdrawal_submitted', $wrael_plugin_common, 'wps_rma_eu_withdrawal_send_emails', 10, 2 );

		// WPS-8379: Guest return magic-link email.
		$this->loader->add_action( 'wps_rma_guest_return_send_link', $wrael_plugin_common, 'wps_rma_guest_return_send_link', 10, 2 );
		// #204: Record the EU withdrawal delivery date when an order is marked Completed (a manual date is kept).
		$this->loader->add_action( 'woocommerce_order_status_completed', $wrael_plugin_common, 'wps_rma_record_delivery_date_on_complete', 10, 2 );
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since 1.0.0
	 */
	private function woo_refund_and_exchange_lite_public_hooks() {

		$wrael_plugin_public = new Woo_Refund_And_Exchange_Lite_Public( $this->wrael_get_plugin_name(), $this->wrael_get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $wrael_plugin_public, 'wrael_public_enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $wrael_plugin_public, 'wrael_public_enqueue_scripts' );
		// WPS-8386: Enqueue Turnstile JS when site key is set.
		$this->loader->add_action( 'wp_enqueue_scripts', $wrael_plugin_public, 'wps_rma_enqueue_turnstile_script' );

		$this->loader->add_filter( 'woocommerce_my_account_my_orders_actions', $wrael_plugin_public, 'wps_rma_refund_button', 10, 2 );
		$this->loader->add_action( 'woocommerce_order_details_after_order_table', $wrael_plugin_public, 'wps_rma_return_button_and_details' );

		// template include.
		$this->loader->add_filter( 'template_include', $wrael_plugin_public, 'wps_rma_product_return_template' );

		// WPS-8378: EU Withdrawal button hooks.
		$this->loader->add_filter( 'woocommerce_my_account_my_orders_actions', $wrael_plugin_public, 'wps_rma_eu_withdrawal_button', 20, 2 );
		$this->loader->add_action( 'woocommerce_order_details_after_order_table', $wrael_plugin_public, 'wps_rma_eu_withdrawal_button_order_view' );
		$this->loader->add_action( 'woocommerce_email_order_details', $wrael_plugin_public, 'wps_rma_eu_withdrawal_email_link', 20, 4 );
		$this->loader->add_filter( 'template_include', $wrael_plugin_public, 'wps_rma_eu_withdrawal_template' );
		$this->loader->add_action( 'init', $wrael_plugin_public, 'wps_rma_eu_withdrawal_register_shortcode' );

		// WPS-8379: Guest Returns.
		$this->loader->add_action( 'init', $wrael_plugin_public, 'wps_rma_guest_return_register_shortcode' );
	}

	/**
	 * Register all of the hooks related to the api functionality
	 * of the plugin.
	 *
	 * @since 1.0.0
	 */
	private function woo_refund_and_exchange_lite_api_hooks() {
		$wrael_plugin_api = new Woo_Refund_And_Exchange_Lite_Rest_Api( $this->wrael_get_plugin_name(), $this->wrael_get_version() );
		$this->loader->add_action( 'rest_api_init', $wrael_plugin_api, 'wps_rma_add_endpoint' );
	}


	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since 1.0.0
	 */
	public function wrael_run() {
		$this->loader->wrael_run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since  1.0.0
	 * @return string    The name of the plugin.
	 */
	public function wrael_get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since  1.0.0
	 * @return Woo_Refund_And_Exchange_Lite_Loader    Orchestrates the hooks of the plugin.
	 */
	public function wrael_get_loader() {
		return $this->loader;
	}


	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since  1.0.0
	 * @return Woo_Refund_And_Exchange_Lite_Onboard    Orchestrates the hooks of the plugin.
	 */
	public function wrael_get_onboard() {
		return $this->wrael_onboard;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since  1.0.0
	 * @return string    The version number of the plugin.
	 */
	public function wrael_get_version() {
		return $this->version;
	}
	/**
	 * Check is usage tracking is enable
	 *
	 * @version 1.0.0
	 * @name is_enbale_usage_tracking
	 */
	public static function is_enbale_usage_tracking() {
		$check_is_enable = get_option( 'wrael_enable_tracking', false );
		return 'on' === $check_is_enable ? true : false;
	}

	/**
	 * Predefined default wps_rma_plug tabs.
	 *
	 * @return Array An key=>value pair of Woo Refund And Exchange Lite tabs.
	 */
	public function wps_rma_plug_default_tabs() {

		$rma_pro_activate = 'wps_rma_pro_class';
		if ( function_exists( 'wps_rma_pro_active' ) && wps_rma_pro_active() ) {
			$rma_pro_activate = null;
		}
		$wrael_default_tabs = array();
		$wrael_default_tabs['woo-refund-and-exchange-lite-overview']      = array(
			'title'     => esc_html__( 'Overview', 'woo-refund-and-exchange-lite' ),
			'name'      => 'woo-refund-and-exchange-lite-overview',
			'file_path' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/woo-refund-and-exchange-lite-overview.php',
		);
		$wrael_default_tabs['woo-refund-and-exchange-lite-rma-request'] = array(
			'title'     => esc_html__( 'RMA Request', 'woo-refund-and-exchange-lite' ),
			'name'      => 'woo-refund-and-exchange-lite-rma-request',
			'file_path' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/woo-refund-and-exchange-lite-rma-request.php',
		);
		$wrael_default_tabs['woo-refund-and-exchange-lite-analytics'] = array(
			'title'     => esc_html__( 'Analytics', 'woo-refund-and-exchange-lite' ),
			'name'      => 'woo-refund-and-exchange-lite-analytics',
			'file_path' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/woo-refund-and-exchange-lite-analytics.php',
		);
		$wrael_default_tabs['woo-refund-and-exchange-lite-general'] = array(
			'title'     => esc_html__( 'General', 'woo-refund-and-exchange-lite' ),
			'name'      => 'woo-refund-and-exchange-lite-general',
			'file_path' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/woo-refund-and-exchange-lite-general.php',
		);
		$wrael_default_tabs['woo-refund-and-exchange-lite-refund']  = array(
			'title'     => esc_html__( 'Refund', 'woo-refund-and-exchange-lite' ),
			'name'      => 'woo-refund-and-exchange-lite-refund',
			'file_path' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/woo-refund-and-exchange-lite-refund.php',
		);
		$wrael_default_tabs = apply_filters( 'wps_rma_plugin_admin_settings_tabs_addon_before', $wrael_default_tabs );
		$wrael_default_tabs['woo-refund-and-exchange-lite-policies'] = array(
			'title'     => esc_html__( 'RMA Policies', 'woo-refund-and-exchange-lite' ),
			'name'      => 'woo-refund-and-exchange-lite-refund-policies',
			'file_path' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/woo-refund-and-exchange-lite-policies.php',
		);
		$wrael_default_tabs['woo-refund-and-exchange-lite-order-message'] = array(
			'title'     => esc_html__( 'Order Message', 'woo-refund-and-exchange-lite' ),
			'name'      => 'woo-refund-and-exchange-lite-order-message',
			'file_path' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/woo-refund-and-exchange-lite-order-message.php',
		);
		// WPS-8378: EU Withdrawal tab.
		$wrael_default_tabs['woo-refund-and-exchange-lite-eu-withdrawal'] = array(
			'title'     => esc_html__( 'EU Withdrawal', 'woo-refund-and-exchange-lite' ),
			'name'      => 'woo-refund-and-exchange-lite-eu-withdrawal',
			'file_path' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/woo-refund-and-exchange-lite-eu-withdrawal.php',
		);
		// WPS-8379: Guest Returns tab (#213).
		$wrael_default_tabs['woo-refund-and-exchange-lite-guest-return'] = array(
			'title'     => esc_html__( 'Guest Returns', 'woo-refund-and-exchange-lite' ),
			'name'      => 'woo-refund-and-exchange-lite-guest-return',
			'file_path' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/woo-refund-and-exchange-lite-guest-return.php',
		);
		$wrael_default_tabs = apply_filters( 'wps_rma_plugin_admin_settings_tabs_addon_after', $wrael_default_tabs );
		$wrael_default_tabs['woo-refund-and-exchange-lite-developer']     = array(
			'title'     => esc_html__( 'Developer', 'woo-refund-and-exchange-lite' ),
			'name'      => 'woo-refund-and-exchange-lite-developer',
			'file_path' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/woo-refund-and-exchange-lite-developer.php',
		);
		$wrael_default_tabs['woo-refund-and-exchange-lite-api']           = array(
			'title'     => esc_html__( 'API Setting', 'woo-refund-and-exchange-lite' ),
			'name'      => 'woo-refund-and-exchange-lite-api',
			'file_path' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/woo-refund-and-exchange-lite-api.php',
		);
		// sms notification settings.
		$wrael_default_tabs['woo-refund-and-exchange-lite-sms-notification']           = array(
			'title'     => esc_html__( 'SMS Notification', 'woo-refund-and-exchange-lite' ),
			'name'      => 'woo-refund-and-exchange-lite-sms-notification',
			'class'     => $rma_pro_activate,
			'file_path' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/pro_setting_templates/woo-refund-and-exchange-lite-sms-notification.php',
		);
		// sms notification settings.

		// whatsapp notification settings.
		$wrael_default_tabs['woo-refund-and-exchange-lite-whatsapp-notification']           = array(
			'title'     => esc_html__( 'WhatsApp Notification', 'woo-refund-and-exchange-lite' ),
			'name'      => 'woo-refund-and-exchange-lite-whatsapp-notification',
			'class'     => $rma_pro_activate,
			'file_path' => WOO_REFUND_AND_EXCHANGE_LITE_DIR_PATH . 'admin/partials/pro_setting_templates/woo-refund-and-exchange-lite-whatsapp-notification.php',
		);
		// whatsapp notification settings.
		$wrael_default_tabs = apply_filters( 'wps_rma_plugin_standard_admin_settings_tabs', $wrael_default_tabs );
		return $wrael_default_tabs;
	}

	/**
	 * Locate and load appropriate tempate.
	 *
	 * @since 1.0.0
	 * @param string $path   path file for inclusion.
	 * @param array  $params parameters to pass to the file for access.
	 */
	public function wps_rma_plug_load_template( $path, $params = array() ) {

		if ( file_exists( $path ) ) {

			include $path;
		} else {

			/* translators: %s: file path */
			$wrael_notice = sprintf( esc_html__( 'Unable to locate file at location "%s". Some features may not work properly in this plugin. Please contact us!', 'woo-refund-and-exchange-lite' ), $path );
			$this->wps_rma_plug_admin_notice( $wrael_notice, 'error' );
		}
	}

	/**
	 * Show admin notices.
	 *
	 * @param string $wrael_message Message to display.
	 * @param string $type        notice type, accepted values - error/update/update-nag.
	 * @since 1.0.0
	 */
	public static function wps_rma_plug_admin_notice( $wrael_message, $type = 'error' ) {

		$wrael_classes = 'notice ';

		switch ( $type ) {

			case 'update':
				$wrael_classes .= 'updated is-dismissible';
				break;

			case 'update-nag':
				$wrael_classes .= 'update-nag is-dismissible';
				break;

			case 'success':
				$wrael_classes .= 'notice-success is-dismissible';
				break;
			case 'success2':
				$wrael_classes .= 'notice-success policies-success is-dismissible';
				break;

			default:
				$wrael_classes .= 'notice-error is-dismissible';
		}

		$wrael_notice  = '<div class="' . esc_attr( $wrael_classes ) . '">';
		$wrael_notice .= '<p>' . esc_html( $wrael_message ) . '</p>';
		$wrael_notice .= '</div>';

		echo wp_kses_post( $wrael_notice );
	}

	/**
	 * Generate html components.
	 *
	 * @param string $wrael_components html to display.
	 * @since 1.0.0
	 */
	public function wps_rma_plug_generate_html( $wrael_components = array() ) {
		if ( is_array( $wrael_components ) && ! empty( $wrael_components ) ) {
			foreach ( $wrael_components as $wrael_component ) {
				if ( ! empty( $wrael_component['type'] ) && ! empty( $wrael_component['id'] ) ) {
					switch ( $wrael_component['type'] ) {

						case 'title':
							?>
						<div class="wps-form-group wps-form-group__section-title" style="border-top:1px solid #e2e8f0;padding-top:20px;margin-top:12px;">
							<h3 style="font-size:14px;font-weight:600;color:#1e293b;margin:0 0 4px;"><?php echo isset( $wrael_component['title'] ) ? esc_html( $wrael_component['title'] ) : ''; ?></h3>
							<?php if ( ! empty( $wrael_component['description'] ) ) : ?>
								<p style="font-size:13px;color:#64748b;margin:0;"><?php echo esc_html( $wrael_component['description'] ); ?></p>
							<?php endif; ?>
						</div>
							<?php
							break;

						case 'hidden':
						case 'number':
						case 'email':
						case 'text':
							?>
						<div class="wps-form-group wps-wrael-<?php echo esc_attr( $wrael_component['type'] ); ?>">
							<div class="wps-form-group__label">
								<label for="<?php echo esc_attr( $wrael_component['id'] ); ?>" class="wps-form-label"><?php echo ( isset( $wrael_component['title'] ) ? esc_html( $wrael_component['title'] ) : '' ); ?></label>
							</div>
							<div class="wps-form-group__control">
								<label class="mdc-text-field mdc-text-field--outlined">
									<span class="mdc-notched-outline">
										<span class="mdc-notched-outline__leading"></span>
										<span class="mdc-notched-outline__notch">
							<?php if ( 'number' !== $wrael_component['type'] ) { ?>
												<span class="mdc-floating-label" id="my-label-id" style=""><?php echo ( isset( $wrael_component['placeholder'] ) ? esc_attr( $wrael_component['placeholder'] ) : '' ); ?></span>
						<?php } ?>
										</span>
										<span class="mdc-notched-outline__trailing"></span>
									</span>
									<input
									class="mdc-text-field__input <?php echo ( isset( $wrael_component['class'] ) ? esc_attr( $wrael_component['class'] ) : '' ); ?>" 
									name="<?php echo ( isset( $wrael_component['name'] ) ? esc_html( $wrael_component['name'] ) : esc_html( $wrael_component['id'] ) ); ?>"
									id="<?php echo esc_attr( $wrael_component['id'] ); ?>"
									type="<?php echo esc_attr( $wrael_component['type'] ); ?>"
									value="<?php echo ( isset( $wrael_component['value'] ) ? esc_attr( $wrael_component['value'] ) : '' ); ?>"
									placeholder="<?php echo ( isset( $wrael_component['placeholder'] ) ? esc_attr( $wrael_component['placeholder'] ) : '' ); ?>"
									<?php
									if ( 'number' === $wrael_component['type'] ) {
										?>
									min = "<?php echo ( isset( $wrael_component['min'] ) ? esc_attr( $wrael_component['min'] ) : '' ); ?>"
									max = "<?php echo ( isset( $wrael_component['max'] ) ? esc_attr( $wrael_component['max'] ) : '' ); ?>"
										<?php
									}
									echo ' ' . ( isset( $wrael_component['attr'] ) ? esc_attr( $wrael_component['attr'] ) : '' );
									?>
									>
								</label>
								<div class="mdc-text-field-helper-line">
									<div class="mdc-text-field-helper-text--persistent wps-helper-text" id="" aria-hidden="true"><?php echo ( isset( $wrael_component['description'] ) ? wp_kses_post( $wrael_component['description'] ) : '' ); ?></div>
								</div>
							</div>
						</div>
							<?php
							break;

						case 'color':
							$current_color = '';

							if ( isset( $wrael_component['value'] ) && sanitize_hex_color( $wrael_component['value'] ) ) {
								$current_color = $wrael_component['value'];
							} elseif ( isset( $wrael_component['placeholder'] ) && sanitize_hex_color( $wrael_component['placeholder'] ) ) {
								$current_color = $wrael_component['placeholder'];
							} else {
								$current_color = '#000000';
							}
							?>
						<div class="wps-form-group wps-wrael-color">
							<div class="wps-form-group__label">
								<label for="<?php echo esc_attr( $wrael_component['id'] ); ?>" class="wps-form-label"><?php echo ( isset( $wrael_component['title'] ) ? esc_html( $wrael_component['title'] ) : '' ); ?></label>
							</div>
							<div class="wps-form-group__control">
								<div class="wps-rma-color-field" style="--wps-rma-color-current: <?php echo esc_attr( $current_color ); ?>;">
									<input
									class="wps-rma-color-field__input <?php echo ( isset( $wrael_component['class'] ) ? esc_attr( $wrael_component['class'] ) : '' ); ?>"
									name="<?php echo ( isset( $wrael_component['name'] ) ? esc_html( $wrael_component['name'] ) : esc_html( $wrael_component['id'] ) ); ?>"
									id="<?php echo esc_attr( $wrael_component['id'] ); ?>"
									type="color"
									value="<?php echo esc_attr( $current_color ); ?>"
									title="<?php echo esc_attr( $current_color ); ?>"
									aria-label="<?php echo ( isset( $wrael_component['title'] ) ? esc_attr( $wrael_component['title'] ) : esc_attr__( 'Choose color', 'woo-refund-and-exchange-lite' ) ); ?>"
									<?php echo ' ' . ( isset( $wrael_component['attr'] ) ? esc_attr( $wrael_component['attr'] ) : '' ); ?>
									>
									<div class="wps-rma-color-field__content">
										<div class="wps-rma-color-field__meta">
											<span class="wps-rma-color-field__eyebrow"><?php esc_html_e( 'Aurora Luxe', 'woo-refund-and-exchange-lite' ); ?></span>
											<span class="wps-rma-color-field__value"><?php echo esc_html( strtoupper( $current_color ) ); ?></span>
										</div>
										<span class="wps-rma-color-field__hint"><?php esc_html_e( 'Choose a color for this Aurora Luxe setting.', 'woo-refund-and-exchange-lite' ); ?></span>
									</div>
								</div>
								<div class="mdc-text-field-helper-line">
									<div class="mdc-text-field-helper-text--persistent wps-helper-text" id="" aria-hidden="true"><?php echo ( isset( $wrael_component['description'] ) ? wp_kses_post( $wrael_component['description'] ) : '' ); ?></div>
								</div>
							</div>
						</div>
							<?php
							break;

						case 'password':
							?>
						<div class="wps-form-group">
							<div class="wps-form-group__label">
								<label for="<?php echo esc_attr( $wrael_component['id'] ); ?>" class="wps-form-label"><?php echo ( isset( $wrael_component['title'] ) ? esc_html( $wrael_component['title'] ) : '' ); ?></label>
							</div>
							<div class="wps-form-group__control">
								<label class="mdc-text-field mdc-text-field--outlined mdc-text-field--with-trailing-icon">
									<span class="mdc-notched-outline">
										<span class="mdc-notched-outline__leading"></span>
										<span class="mdc-notched-outline__notch">
										</span>
										<span class="mdc-notched-outline__trailing"></span>
									</span>
									<input 
									class="mdc-text-field__input <?php echo ( isset( $wrael_component['class'] ) ? esc_attr( $wrael_component['class'] ) : '' ); ?> wps-form__password" 
									name="<?php echo ( isset( $wrael_component['name'] ) ? esc_html( $wrael_component['name'] ) : esc_html( $wrael_component['id'] ) ); ?>"
									id="<?php echo esc_attr( $wrael_component['id'] ); ?>"
									type="<?php echo esc_attr( $wrael_component['type'] ); ?>"
									value="<?php echo ( isset( $wrael_component['value'] ) ? esc_attr( $wrael_component['value'] ) : '' ); ?>"
									placeholder="<?php echo ( isset( $wrael_component['placeholder'] ) ? esc_attr( $wrael_component['placeholder'] ) : '' ); ?>"
									>
									<i class="material-icons mdc-text-field__icon mdc-text-field__icon--trailing wps-password-hidden" tabindex="0" role="button">visibility</i>
								</label>
								<div class="mdc-text-field-helper-line">
									<div class="mdc-text-field-helper-text--persistent wps-helper-text" id="" aria-hidden="true"><?php echo ( isset( $wrael_component['description'] ) ? esc_attr( $wrael_component['description'] ) : '' ); ?></div>
								</div>
							</div>
						</div>
							<?php
							break;

						case 'textarea':
							?>
						<div class="wps-form-group">
							<div class="wps-form-group__label">
								<label class="wps-form-label" for="<?php echo esc_attr( $wrael_component['id'] ); ?>"><?php echo ( isset( $wrael_component['title'] ) ? esc_html( $wrael_component['title'] ) : '' ); ?></label>
							</div>
							<div class="wps-form-group__control">
								<label class="mdc-text-field mdc-text-field--outlined mdc-text-field--textarea"      for="text-field-hero-input">
									<span class="mdc-notched-outline">
										<span class="mdc-notched-outline__leading"></span>
										<span class="mdc-notched-outline__notch">
											<span class="mdc-floating-label"><?php echo ( isset( $wrael_component['placeholder'] ) ? esc_attr( $wrael_component['placeholder'] ) : '' ); ?></span>
										</span>
										<span class="mdc-notched-outline__trailing"></span>
									</span>
									<span class="mdc-text-field__resizer">
										<textarea rows=<?php echo ( isset( $wrael_component['rows'] ) ) ? esc_attr( $wrael_component['rows'] ) : ''; ?> cols=<?php echo ( isset( $wrael_component['cols'] ) ) ? esc_attr( $wrael_component['cols'] ) : ''; ?> class="mdc-text-field__input <?php echo ( isset( $wrael_component['class'] ) ? esc_attr( $wrael_component['class'] ) : '' ); ?>" rows="2" cols="25" aria-label="Label" name="<?php echo ( isset( $wrael_component['name'] ) ? esc_html( $wrael_component['name'] ) : esc_html( $wrael_component['id'] ) ); ?>" id="<?php echo esc_attr( $wrael_component['id'] ); ?>" placeholder="<?php echo ( isset( $wrael_component['placeholder'] ) ? esc_attr( $wrael_component['placeholder'] ) : '' ); ?>"><?php echo ( isset( $wrael_component['value'] ) ? esc_textarea( $wrael_component['value'] ) : '' ); ?></textarea>
									</span>
								</label>
								<div class="mdc-text-field-helper-line">
									<div class="mdc-text-field-helper-text--persistent wps-helper-text" id="" aria-hidden="true"><?php echo ( isset( $wrael_component['description'] ) ? esc_attr( $wrael_component['description'] ) : '' ); ?></div>
								</div>
							</div>
						</div>
							<?php
							break;

						case 'select':
						case 'multiselect':
							?>
						<div class="wps-form-group">
							<div class="wps-form-group__label">
								<label class="wps-form-label" for="<?php echo esc_attr( $wrael_component['id'] ); ?>"><?php echo ( isset( $wrael_component['title'] ) ? esc_html( $wrael_component['title'] ) : '' ); ?></label>
							</div>
							<div class="wps-form-group__control">
								<div class="wps-form-select">
									<select id="<?php echo esc_attr( $wrael_component['id'] ); ?>" name="<?php echo ( isset( $wrael_component['name'] ) ? esc_html( $wrael_component['name'] ) : esc_html( $wrael_component['id'] ) ); ?><?php echo ( 'multiselect' === $wrael_component['type'] ) ? '[]' : ''; ?>" id="<?php echo esc_attr( $wrael_component['id'] ); ?>" class="mdl-textfield__input <?php echo ( isset( $wrael_component['class'] ) ? esc_attr( $wrael_component['class'] ) : '' ); ?>" <?php echo 'multiselect' === $wrael_component['type'] ? 'multiple="multiple"' : ''; ?> >
							<?php
							foreach ( $wrael_component['options'] as $wrael_key => $wrael_val ) {
								?>
											<option value="<?php echo esc_attr( $wrael_key ); ?>"
												<?php
												if ( is_array( $wrael_component['value'] ) ) {
													selected( in_array( (string) $wrael_key, $wrael_component['value'], true ), true );
												} else {
													selected( $wrael_component['value'], (string) $wrael_key );
												}
												?>
												>
												<?php echo esc_html( $wrael_val ); ?>
											</option>
										<?php
							}
							?>
									</select>
									<label class="mdl-textfield__label" for="<?php echo esc_attr( $wrael_component['id'] ); ?>"><?php echo ( isset( $wrael_component['description'] ) ? esc_attr( $wrael_component['description'] ) : '' ); ?></label>
								</div>
							</div>
						</div>

							<?php
							break;

						case 'checkbox':
							?>
						<div class="wps-form-group">
							<div class="wps-form-group__label">
								<label for="<?php echo esc_attr( $wrael_component['id'] ); ?>" class="wps-form-label"><?php echo ( isset( $wrael_component['title'] ) ? esc_html( $wrael_component['title'] ) : '' ); ?></label>
							</div>
							<div class="wps-form-group__control wps-pl-4">
								<div class="mdc-form-field">
									<div class="mdc-checkbox">
										<input 
										name="<?php echo ( isset( $wrael_component['name'] ) ? esc_html( $wrael_component['name'] ) : esc_html( $wrael_component['id'] ) ); ?>"
										id="<?php echo esc_attr( $wrael_component['id'] ); ?>"
										type="checkbox"
										class="mdc-checkbox__native-control <?php echo ( isset( $wrael_component['class'] ) ? esc_attr( $wrael_component['class'] ) : '' ); ?>"
										value="<?php echo ( isset( $wrael_component['value'] ) ? esc_attr( $wrael_component['value'] ) : '' ); ?>"
							<?php checked( $wrael_component['value'], '1' ); ?>
										/>
										<div class="mdc-checkbox__background">
											<svg class="mdc-checkbox__checkmark" viewBox="0 0 24 24">
												<path class="mdc-checkbox__checkmark-path" fill="none" d="M1.73,12.91 8.1,19.28 22.79,4.59"/>
											</svg>
											<div class="mdc-checkbox__mixedmark"></div>
										</div>
										<div class="mdc-checkbox__ripple"></div>
									</div>
									<label for="checkbox-1"><?php echo ( isset( $wrael_component['description'] ) ? esc_attr( $wrael_component['description'] ) : '' ); ?></label>
								</div>
							</div>
						</div>
							<?php
							break;

						case 'radio':
							?>
						<div class="wps-form-group">
							<div class="wps-form-group__label">
								<label for="<?php echo esc_attr( $wrael_component['id'] ); ?>" class="wps-form-label"><?php echo ( isset( $wrael_component['title'] ) ? esc_html( $wrael_component['title'] ) : '' ); ?></label>
							</div>
							<div class="wps-form-group__control wps-pl-4">
								<div class="wps-flex-col">
							<?php
							foreach ( $wrael_component['options'] as $wrael_radio_key => $wrael_radio_val ) {
								?>
										<div class="mdc-form-field">
											<div class="mdc-radio">
												<input
												name="<?php echo ( isset( $wrael_component['name'] ) ? esc_html( $wrael_component['name'] ) : esc_html( $wrael_component['id'] ) ); ?>"
												value="<?php echo esc_attr( $wrael_radio_key ); ?>"
												type="radio"
												class="mdc-radio__native-control <?php echo ( isset( $wrael_component['class'] ) ? esc_attr( $wrael_component['class'] ) : '' ); ?>"
								<?php checked( $wrael_radio_key, $wrael_component['value'] ); ?>
												>
												<div class="mdc-radio__background">
													<div class="mdc-radio__outer-circle"></div>
													<div class="mdc-radio__inner-circle"></div>
												</div>
												<div class="mdc-radio__ripple"></div>
											</div>
											<label class="label_<?php echo ( ! empty( $wrael_radio_key ) ? esc_attr( $wrael_radio_key ) : 'default' ); ?>" for="radio-1"><?php echo esc_html( $wrael_radio_val ); ?></label>
										</div>    
								<?php
							}
							?>
								</div>
							</div>
						</div>
							<?php
							break;

						case 'radio-switch':
							?>

						<div class="wps-form-group">
							<div class="wps-form-group__label">
								<label for="" class="wps-form-label"><?php echo ( isset( $wrael_component['title'] ) ? esc_html( $wrael_component['title'] ) : '' ); ?></label>
							</div>
							<div class="wps-form-group__control">
								<div>
									<div class="mdc-switch">
										<div class="mdc-switch__track"></div>
										<div class="mdc-switch__thumb-underlay">
											<div class="mdc-switch__thumb"></div>
											<input name="<?php echo ( isset( $wrael_component['name'] ) ? esc_html( $wrael_component['name'] ) : esc_html( $wrael_component['id'] ) ); ?>" type="checkbox" id="<?php echo esc_html( $wrael_component['id'] ); ?>" value="on" class="mdc-switch__native-control <?php echo ( isset( $wrael_component['class'] ) ? esc_attr( $wrael_component['class'] ) : '' ); ?>" role="switch" aria-checked="
							<?php
							if ( 'on' === $wrael_component['value'] ) {
								echo 'true';
							} else {
								echo 'false';
							}
							?>
											"
											<?php checked( $wrael_component['value'], 'on' ); ?>
											>
										</div>
									</div>
								</div>
								<div class="mdc-text-field-helper-line">
									<div class="mdc-text-field-helper-text--persistent wps-helper-text" id="" aria-hidden="true"><?php echo ( isset( $wrael_component['description'] ) ? wp_kses_post( $wrael_component['description'] ) : '' ); ?></div>
								</div>
							</div>
						</div>
							<?php
							break;

						case 'button':
							?>
						<div class="wps-form-group">
							<div class="wps-form-group__control">
								<button class="mdc-button mdc-button--raised" name= "<?php echo ( isset( $wrael_component['name'] ) ? esc_html( $wrael_component['name'] ) : esc_html( $wrael_component['id'] ) ); ?>"
									id="<?php echo esc_attr( $wrael_component['id'] ); ?>"> <span class="mdc-button__ripple"></span>
									<span class="mdc-button__label <?php echo ( isset( $wrael_component['class'] ) ? esc_attr( $wrael_component['class'] ) : '' ); ?>"><?php echo ( isset( $wrael_component['button_text'] ) ? esc_html( $wrael_component['button_text'] ) : '' ); ?></span>
								</button>
							</div>
						</div>

							<?php
							break;

						case 'multi':
							?>
							<div class="wps-form-group wps-wrael-<?php echo esc_attr( $wrael_component['type'] ); ?>">
								<div class="wps-form-group__label">
									<label for="<?php echo esc_attr( $wrael_component['id'] ); ?>" class="wps-form-label"><?php echo ( isset( $wrael_component['title'] ) ? esc_html( $wrael_component['title'] ) : '' ); ?></label>
									</div>
									<div class="wps-form-group__control">
							<?php
							foreach ( $wrael_component['value'] as $component ) {
								?>
											<label class="mdc-text-field mdc-text-field--outlined">
												<span class="mdc-notched-outline">
													<span class="mdc-notched-outline__leading"></span>
													<span class="mdc-notched-outline__notch">
								<?php if ( 'number' !== $component['type'] ) { ?>
															<span class="mdc-floating-label" id="my-label-id" style=""><?php echo ( isset( $wrael_component['placeholder'] ) ? esc_attr( $wrael_component['placeholder'] ) : '' ); ?></span>
							<?php } ?>
													</span>
													<span class="mdc-notched-outline__trailing"></span>
												</span>
												<input 
												class="mdc-text-field__input <?php echo ( isset( $wrael_component['class'] ) ? esc_attr( $wrael_component['class'] ) : '' ); ?>" 
												name="<?php echo ( isset( $wrael_component['name'] ) ? esc_html( $wrael_component['name'] ) : esc_html( $wrael_component['id'] ) ); ?>"
												id="<?php echo esc_attr( $component['id'] ); ?>"
												type="<?php echo esc_attr( $component['type'] ); ?>"
												value="<?php echo ( isset( $wrael_component['value'] ) ? esc_attr( $wrael_component['value'] ) : '' ); ?>"
												placeholder="<?php echo ( isset( $wrael_component['placeholder'] ) ? esc_attr( $wrael_component['placeholder'] ) : '' ); ?>"
												>
											</label>
							<?php } ?>
									<div class="mdc-text-field-helper-line">
										<div class="mdc-text-field-helper-text--persistent wps-helper-text" id="" aria-hidden="true"><?php echo ( isset( $wrael_component['description'] ) ? esc_attr( $wrael_component['description'] ) : '' ); ?></div>
									</div>
								</div>
							</div>
								<?php
							break;
						case 'color':
						case 'date':
						case 'file':
							?>
							<div class="wps-form-group wps-wrael-<?php echo esc_attr( $wrael_component['type'] ); ?>">
								<div class="wps-form-group__label">
									<label for="<?php echo esc_attr( $wrael_component['id'] ); ?>" class="wps-form-label"><?php echo ( isset( $wrael_component['title'] ) ? esc_html( $wrael_component['title'] ) : '' ); ?></label>
								</div>
								<div class="wps-form-group__control">
									<label>
										<input 
										class="<?php echo ( isset( $wrael_component['class'] ) ? esc_attr( $wrael_component['class'] ) : '' ); ?>" 
										name="<?php echo ( isset( $wrael_component['name'] ) ? esc_html( $wrael_component['name'] ) : esc_html( $wrael_component['id'] ) ); ?>"
										id="<?php echo esc_attr( $wrael_component['id'] ); ?>"
										type="<?php echo esc_attr( $wrael_component['type'] ); ?>"
										value="<?php echo ( isset( $wrael_component['value'] ) ? esc_attr( $wrael_component['value'] ) : '' ); ?>"
									<?php echo esc_html( ( 'date' === $wrael_component['type'] ) ? 'max=' . gmdate( 'Y-m-d', strtotime( gmdate( 'Y-m-d', mktime() ) . ' + 365 day' ) ) . 'min=' . gmdate( 'Y-m-d' ) . '' : '' ); ?>
										>
									</label>
									<div class="mdc-text-field-helper-line">
										<div class="mdc-text-field-helper-text--persistent wps-helper-text" id="" aria-hidden="true"><?php echo ( isset( $wrael_component['description'] ) ? esc_attr( $wrael_component['description'] ) : '' ); ?></div>
									</div>
								</div>
							</div>
							<?php
							break;

						case 'submit':
							?>
						<div class="wps-form-group" style="margin-top:16px;">
							<div class="wps-form-group__control">
								<input type="submit"
								name="<?php echo ( isset( $wrael_component['name'] ) ? esc_html( $wrael_component['name'] ) : esc_html( $wrael_component['id'] ) ); ?>"
								id="<?php echo esc_attr( $wrael_component['id'] ); ?>"
								class="<?php echo ( isset( $wrael_component['class'] ) ? esc_attr( $wrael_component['class'] ) : 'button button-primary' ); ?>"
								value="<?php echo esc_attr( $wrael_component['button_text'] ); ?>"
								/>
							</div>
						</div>
							<?php
							break;
						case 'breaker':
							?>
							<div class="wps-form-group__breaker">
							<span><b><?php echo ( isset( $wrael_component['name'] ) ? esc_html( $wrael_component['name'] ) : esc_html( $wrael_component['id'] ) ); ?></span></b>
							</div>
							<?php
							break;
						case 'wp_editor':
							?>
							<div class="wps-form-group">
								<div class="wps-form-group__label">
									<label class="wps-form-label" for="<?php echo esc_attr( $wrael_component['id'] ); ?>"><?php echo ( isset( $wrael_component['title'] ) ? esc_html( $wrael_component['title'] ) : '' ); ?></label>
								</div>
								<div class="wps-form-group__control">
									<span class="mdc-text-field__resizer">
											<?php
											wp_editor( $wrael_component['value'], esc_attr( $wrael_component['id'] ), array( 'editor_height' => 200 ) );
											?>
									</span>
								</div>
							</div>
							<?php
							break;
						case 'time':
							$mwb_wrma_from_time = get_option( $wrael_component['from'], '' );
							$mwb_wrma_to_time   = get_option( $wrael_component['to'], '' );
							?>
							<div class="wps-form-group wps-time-form-group">
								<div class="wps-form-group__label">
									<label class="wps-form-label" for="<?php echo esc_attr( $wrael_component['id'] ); ?>"><?php echo ( isset( $wrael_component['title'] ) ? esc_html( $wrael_component['title'] ) : '' ); ?></label>
								</div>
								<div class="wps-form-group__control">
									<th class="titledesc" scope="row">
										<input type="text" value="<?php echo esc_attr( $mwb_wrma_from_time ); ?>" class="wps_rma_date_time_picker1" id="wps_rma_return_from_time" placeholder="hh:mm AM" name="wps_rma_return_from_time"></input>
									</th>
									<th class="titledesc" scope="row">
										<input type="text" value="<?php echo esc_attr( $mwb_wrma_to_time ); ?>" class="wps_rma_date_time_picker2" id="wps_rma_return_to_time" placeholder="hh:mm PM" name="wps_rma_return_to_time"></input>
									</th>
									<div class="mdc-text-field-helper-line">
										<div class="mdc-text-field-helper-text--persistent wps-helper-text" id="" aria-hidden="true"><?php echo ( isset( $wrael_component['description'] ) ? esc_attr( $wrael_component['description'] ) : '' ); ?></div>
									</div>
								</div>
							</div>
							<?php
							break;
						default:
							break;
					}
				}
			}
		}
	}
}
