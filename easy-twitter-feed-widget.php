<?php
/**
 * Plugin Name:       Easy Twitter Feed Widget
 * Plugin URI:        https://wordpress.org/plugins/easy-twitter-feed-widget/
 * Description:       Show the X (formerly Twitter) posts you choose, and a Follow on X card, with blocks and ready-made designs. No API key needed.
 * Version:           1.0.0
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

define( 'DOXF_VERSION', '1.0.0' );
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
