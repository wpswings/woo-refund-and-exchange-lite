// @ts-check
/**
 * Playwright global setup — runs once before any tests.
 *
 * Dismisses the WooCommerce onboarding wizard on fresh installs so that
 * admin page navigation during browser tests is not intercepted.
 * Uses WP-CLI via child_process when WP_ROOT is available (CI environment).
 */

const { execSync } = require('child_process');

module.exports = async function globalSetup() {
  const wpRoot = process.env.WP_ROOT;
  if ( ! wpRoot ) {
    return; // Skip silently in local dev without WP_ROOT.
  }

  const cmds = [
    `wp option update woocommerce_skip_tour 1 --path="${wpRoot}"`,
    `wp option update woocommerce_task_list_hidden yes --path="${wpRoot}"`,
    `wp option update woocommerce_allow_tracking 0 --path="${wpRoot}"`,
    `wp option update woocommerce_onboarding_profile '{"skipped":true,"completed":true}' --path="${wpRoot}"`,
    // Prevent WooCommerce from redirecting admin requests to its setup wizard.
    // WooCommerce sets woocommerce_should_redirect_to_onboarding=1 on activation,
    // then redirects to admin.php?page=wc-setup which is unregistered in WC 8+,
    // causing HTTP 404 on the first admin visit during tests.
    // IMPORTANT: use "0" not "no" — PHP evaluates non-empty strings as truthy,
    // so "no" still triggers the redirect. PHP string "0" is falsy.
    `wp option update woocommerce_should_redirect_to_onboarding 0 --path="${wpRoot}"`,
    `wp option update woocommerce_task_list_complete yes --path="${wpRoot}"`,
    `wp option update woocommerce_extended_task_list_hidden yes --path="${wpRoot}"`,
  ];

  for ( const cmd of cmds ) {
    try {
      execSync( cmd, { stdio: 'pipe' } );
    } catch ( err ) {
      // Non-fatal: wizard may already be dismissed or WP-CLI may be unavailable.
    }
  }
};
