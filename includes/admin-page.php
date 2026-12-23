<?php
/**
 * Settings → Easy Twitter Feed Widget: the plugin's admin page, with its Dashboard and Settings
 * screens.
 *
 * @package EasyTwitterFeedWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the page to the Settings menu.
 */
function doxf_add_admin_page() {
	$hook = add_options_page(
		__( 'Easy Twitter Feed Widget', 'easy-twitter-feed-widget' ),
		__( 'Easy Twitter Feed Widget', 'easy-twitter-feed-widget' ),
		'manage_options',
		DOXF_ADMIN_PAGE,
		'doxf_render_admin_page'
	);

	if ( $hook ) {
		add_action( 'admin_print_scripts-' . $hook, 'doxf_enqueue_admin_page' );
		add_action( 'load-' . $hook, 'doxf_prepare_admin_page' );
	}
}
add_action( 'admin_menu', 'doxf_add_admin_page' );

/**
 * Hooks up what only this page needs.
 */
function doxf_prepare_admin_page() {
	add_filter( 'admin_body_class', 'doxf_admin_body_class' );
}

/**
 * Marks the page so its styles can adjust the wp-admin layout.
 *
 * @param string $classes Body classes.
 * @return string Body classes.
 */
function doxf_admin_body_class( $classes ) {
	return $classes . ' doxf-admin-page';
}

/**
 * Prints the element the page is drawn into by build/admin/index.js.
 */
function doxf_render_admin_page() {
	printf(
		'<div id="doxf-admin"><p class="doxf-loading">%s</p></div>',
		esc_html__( 'Loading…', 'easy-twitter-feed-widget' )
	);
}

/**
 * Enqueues the page's script and styles.
 */
function doxf_enqueue_admin_page() {
	$asset_file = DOXF_DIR . 'build/admin/index.asset.php';

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;
	$data  = array(
		'version'          => DOXF_VERSION,
		'links'            => doxf_get_links(),
		'newPageUrl'       => admin_url( 'post-new.php?post_type=page' ),
		'hasStarterBlocks' => defined( 'DOSB_VERSION' ),
		'widget'           => doxf_get_widget_options(),
		'hasWidget'        => (bool) is_active_widget( false, false, 'do-etfw' ),
		'widgetsUrl'       => admin_url( 'widgets.php' ),
	);

	wp_enqueue_script( 'doxf-admin', plugins_url( 'build/admin/index.js', DOXF_FILE ), $asset['dependencies'], $asset['version'], true );
	wp_set_script_translations( 'doxf-admin', 'easy-twitter-feed-widget' );
	wp_add_inline_script(
		'doxf-admin',
		'window.doxfAdmin = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP ) . ';',
		'before'
	);
	wp_enqueue_style( 'doxf-admin', plugins_url( 'build/admin/index.css', DOXF_FILE ), array( 'wp-components' ), $asset['version'] );
	wp_style_add_data( 'doxf-admin', 'rtl', 'replace' );
}

/**
 * Adds a link to the page to the plugin's row on the Plugins screen.
 *
 * @param string[] $links Action links.
 * @return string[] Action links.
 */
function doxf_plugin_action_links( $links ) {
	array_unshift(
		$links,
		sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( admin_url( 'options-general.php?page=' . DOXF_ADMIN_PAGE ) ),
			esc_html__( 'Get started', 'easy-twitter-feed-widget' )
		)
	);

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( DOXF_FILE ), 'doxf_plugin_action_links' );

/**
 * Sends the page's address of older versions to the new page.
 */
function doxf_redirect_old_admin_page() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only compared.
	if ( isset( $_GET['page'] ) && 'do-etfw-options' === $_GET['page'] && current_user_can( 'manage_options' ) ) {
		wp_safe_redirect( admin_url( 'options-general.php?page=' . DOXF_ADMIN_PAGE ) );
		exit;
	}
}
add_action( 'wp_admin_page_not_found', 'doxf_redirect_old_admin_page' ); // WordPress 7.2 and later.
add_action( 'admin_page_access_denied', 'doxf_redirect_old_admin_page' ); // WordPress 7.1.
