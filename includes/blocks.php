<?php
/**
 * Registers the blocks and their inserter category.
 *
 * @package EasyTwitterFeedWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The inserter category, shared with the other DesignOrbital plugins so all
 * DesignOrbital blocks sit together.
 */
define( 'DOXF_BLOCK_CATEGORY', 'designorbital-starter-blocks' );

/**
 * Registers every block found by the build.
 */
function doxf_register_blocks() {
	$manifest = DOXF_DIR . 'build/blocks-manifest.php';

	if ( file_exists( $manifest ) ) {
		wp_register_block_types_from_metadata_collection( DOXF_DIR . 'build', $manifest );
	}
}
add_action( 'init', 'doxf_register_blocks' );

/**
 * Adds the "DesignOrbital Blocks" category at the top of the inserter, unless
 * another DesignOrbital plugin has already added it.
 *
 * Other block plugins also put their category first, so this runs last.
 *
 * @param array $categories Block categories.
 * @return array Block categories.
 */
function doxf_block_categories( $categories ) {
	$categories = (array) $categories;

	if ( in_array( DOXF_BLOCK_CATEGORY, wp_list_pluck( $categories, 'slug' ), true ) ) {
		return $categories;
	}

	// The logo is set in src/editor/index.js.
	array_unshift(
		$categories,
		array(
			'slug'  => DOXF_BLOCK_CATEGORY,
			'title' => __( 'DesignOrbital Blocks', 'easy-twitter-feed-widget' ),
			'icon'  => null,
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'doxf_block_categories', PHP_INT_MAX );

/**
 * Enqueues the script that gives the category its logo.
 */
function doxf_enqueue_editor_script() {
	$asset_file = DOXF_DIR . 'build/editor/index.asset.php';

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_script( 'doxf-editor', plugins_url( 'build/editor/index.js', DOXF_FILE ), $asset['dependencies'], $asset['version'], true );
	wp_add_inline_script(
		'doxf-editor',
		'window.doxfEditor = ' . wp_json_encode( array( 'category' => DOXF_BLOCK_CATEGORY ), JSON_HEX_TAG | JSON_HEX_AMP ) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'doxf_enqueue_editor_script' );
