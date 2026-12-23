<?php
/**
 * The pages the admin page links to.
 *
 * One central list. A link left empty is not shown, so a page that is not
 * online yet never becomes a broken link.
 *
 * @package EasyTwitterFeedWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the admin page's links.
 *
 * @return string[] URLs keyed by `docs`, `preview`, `contact` and `starterBlocks`.
 */
function doxf_get_links() {
	/**
	 * Filters the admin page's links.
	 *
	 * @param string[] $links Links; an empty one is not shown.
	 */
	return (array) apply_filters(
		'doxf_links',
		array(
			'docs'          => 'https://designorbital.com/wordpress-doc/how-to-show-x-posts-in-wordpress/',
			'preview'       => 'https://plugins.designorbital.com/easy-twitter-feed-widget-plugin/',
			'contact'       => 'https://designorbital.com/contact/',
			'starterBlocks' => 'https://wordpress.org/plugins/designorbital-starter-blocks/',
		)
	);
}
