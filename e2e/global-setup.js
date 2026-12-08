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
    `wp option update woocommerce_allow_tracking no --path="${wpRoot}"`,
    `wp option update woocommerce_onboarding_profile '{"skipped":true,"completed":true}' --path="${wpRoot}"`,
  ];

  for ( const cmd of cmds ) {
    try {
      execSync( cmd, { stdio: 'pipe' } );
    } catch ( err ) {
      // Non-fatal: wizard may already be dismissed or WP-CLI may be unavailable.
    }
  }
};
