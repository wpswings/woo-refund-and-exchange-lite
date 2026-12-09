// @ts-check
/**
 * Playwright global setup — runs once before any tests.
 *
 * 1. Suppresses WooCommerce onboarding wizard options via WP-CLI so that
 *    admin page navigation is not intercepted by setup-wizard redirects.
 * 2. Performs a warm-up browser login+admin visit so that any first-visit
 *    WordPress/WooCommerce hooks fire before tests (this includes the plugin's
 *    admin_init deactivation guard which removes itself from active_plugins
 *    when it thinks WooCommerce is absent — an edge-case on fresh CI installs).
 * 3. Re-activates both WooCommerce and the RMA plugin via WP-CLI after the
 *    warm-up, overriding any deactivation that the first admin_init triggered.
 *
 * Uses WP-CLI via child_process and @playwright/test browser when WP_ROOT is
 * available (CI environment). Skips silently in local dev without WP_ROOT.
 */

const { execSync } = require( 'child_process' );
const { chromium } = require( '@playwright/test' );

module.exports = async function globalSetup() {
  const wpRoot    = process.env.WP_ROOT;
  const baseUrl   = process.env.BASE_URL || 'http://127.0.0.1:8080';
  const adminUser = process.env.WP_ADMIN_USER || 'admin';
  const adminPass = process.env.WP_ADMIN_PASSWORD || 'admin_password';

  if ( ! wpRoot ) {
    return; // Skip silently in local dev without WP_ROOT.
  }

  // ── Step 1: suppress WooCommerce onboarding redirects BEFORE the warm-up ──
  // IMPORTANT: use "0" not "no" — PHP evaluates non-empty strings as truthy,
  // so "no" still triggers the redirect. PHP string "0" is falsy.
  const suppressCmds = [
    `wp option update woocommerce_should_redirect_to_onboarding 0 --path="${wpRoot}"`,
    `wp option update woocommerce_skip_tour 1 --path="${wpRoot}"`,
    `wp option update woocommerce_task_list_hidden yes --path="${wpRoot}"`,
    `wp option update woocommerce_allow_tracking 0 --path="${wpRoot}"`,
    `wp option update woocommerce_onboarding_profile '{"skipped":true,"completed":true}' --path="${wpRoot}"`,
    `wp option update woocommerce_task_list_complete yes --path="${wpRoot}"`,
    `wp option update woocommerce_extended_task_list_hidden yes --path="${wpRoot}"`,
    `wp option update woocommerce_extended_task_list_complete yes --path="${wpRoot}"`,
    // Suppress the WP Swings "Welcome to WP Swings" onboarding popup.
    // The popup is an MDC dialog rendered via admin_footer that blocks all
    // pointer events (via its scrim) until dismissed. It shows unless the
    // option wps_rma_onboarding_data_sent is "sent" (already submitted).
    `wp option update wps_rma_onboarding_data_sent sent --path="${wpRoot}"`,
    // Also skip the 2-day re-show timer by setting skipped timestamp to now (seconds).
    `wp option update wps_rma_onboarding_data_skipped ${Math.floor( Date.now() / 1000 )} --path="${wpRoot}"`,
  ];

  for ( const cmd of suppressCmds ) {
    try {
      execSync( cmd, { stdio: 'pipe' } );
    } catch ( err ) {
      // Non-fatal: option may not exist yet or WP-CLI may be temporarily unavailable.
    }
  }

  // ── Step 2: warm-up browser visit to trigger first-visit admin_init hooks ──
  // The plugin's main file registers add_action('admin_init', 'wps_rma_plugin_deactivate_lite')
  // when it detects WooCommerce as inactive. On fresh installs the first browser
  // request to wp-admin fires admin_init which deactivates the plugin before any
  // test navigates there. We trigger that first-visit here, in global setup, so
  // the deactivation (if it fires) happens before we re-activate in Step 3.
  const browser = await chromium.launch();
  try {
    const page = await browser.newPage();
    await page.goto( `${baseUrl}/wp-login.php` );
    await page.fill( '#user_login', adminUser );
    await page.fill( '#user_pass', adminPass );
    await page.click( '#wp-submit' );
    // Wait for any URL under /wp-admin/ — this includes wizard redirects such as
    // admin.php?page=wc-setup or admin.php?page=wc-admin which still match the pattern.
    await page.waitForURL( /wp-admin/, { timeout: 20_000 } );
    // Navigate to dashboard to ensure admin_init has fired at least once.
    await page.goto( `${baseUrl}/wp-admin/index.php`, { waitUntil: 'networkidle', timeout: 20_000 } );
  } catch ( err ) {
    // Non-fatal: if the warm-up fails the re-activation in Step 3 still runs.
    console.warn( '[global-setup] Warm-up browser visit failed:', err.message );
  } finally {
    await browser.close();
  }

  // ── Step 3: re-activate plugins after the warm-up ──
  // If admin_init deactivated our plugin (or WooCommerce) during the warm-up,
  // WP-CLI activation here restores them before any Playwright test browser
  // navigates to the admin pages.
  const activateCmds = [
    `wp plugin activate woocommerce --path="${wpRoot}"`,
    `wp plugin activate woo-refund-and-exchange-lite --path="${wpRoot}"`,
  ];

  for ( const cmd of activateCmds ) {
    try {
      execSync( cmd, { stdio: 'pipe' } );
    } catch ( err ) {
      // Non-fatal: plugin may already be active.
    }
  }
};
