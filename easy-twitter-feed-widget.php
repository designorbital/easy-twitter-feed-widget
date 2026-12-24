<?php
/**
 * Plugin Name:       Easy Twitter Feed Widget
 * Plugin URI:        https://wordpress.org/plugins/easy-twitter-feed-widget/
 * Description:       Show the X (formerly Twitter) posts you choose, and a Follow on X card, with blocks and ready-made designs. No API key needed.
 * Version:           1.0.1
 * Requires at least: 7.1
 * Requires PHP:      7.4
 * Author:            DesignOrbital
 * Author URI:        https://designorbital.com/
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       easy-twitter-feed-widget
 *
 * @package EasyTwitterFeedWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DOXF_VERSION', '1.0.1' );
define( 'DOXF_FILE', __FILE__ );
define( 'DOXF_DIR', trailingslashit( plugin_dir_path( DOXF_FILE ) ) );
define( 'DOXF_ADMIN_PAGE', 'easy-twitter-feed-widget-page' );

require_once DOXF_DIR . 'includes/posts.php';
require_once DOXF_DIR . 'includes/cards.php';
require_once DOXF_DIR . 'includes/blocks.php';
require_once DOXF_DIR . 'includes/patterns.php';
require_once DOXF_DIR . 'includes/links.php';
require_once DOXF_DIR . 'includes/widget.php';
require_once DOXF_DIR . 'includes/admin-page.php';
require_once DOXF_DIR . 'includes/review-notice.php';

/**
 * Asks for the plugin's page to open after activation.
 *
 * Only a short-lived flag is set here; the redirect happens on the next admin
 * load. Network-wide activation does not redirect.
 *
 * @param bool $network_wide Whether the plugin is activated for the whole network.
 */
function doxf_activate( $network_wide = false ) {
	if ( ! $network_wide ) {
		set_transient( 'doxf_activation_redirect', 1, 30 );
	}
}
register_activation_hook( __FILE__, 'doxf_activate' );

/**
 * Opens the plugin's page once, right after the plugin is activated.
 *
 * Skipped when several plugins are activated together, in the network admin
 * and for users who cannot open the page.
 */
function doxf_activation_redirect() {
	// Background requests leave the flag for the next page load.
	if ( wp_doing_ajax() || ! get_transient( 'doxf_activation_redirect' ) ) {
		return;
	}

	delete_transient( 'doxf_activation_redirect' );

	if (
		is_network_admin() ||
		! current_user_can( 'manage_options' ) ||
		isset( $_GET['activate-multi'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only checks which WordPress screen this is.
	) {
		return;
	}

	wp_safe_redirect( admin_url( 'options-general.php?page=' . DOXF_ADMIN_PAGE ) );
	exit;
}
add_action( 'admin_init', 'doxf_activation_redirect' );
