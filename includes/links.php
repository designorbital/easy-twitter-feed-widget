<?php
/**
 * The pages the admin page links to, and the cards of its Blocks screen.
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
 * @return string[] URLs keyed by `docs`, `preview`, `contact` and `starterBlocks`, and
 *                  `review` from includes/review-notice.php.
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

/**
 * Returns the cards of the Blocks screen.
 *
 * @return array[] Arrays with `name`, `title`, `description`, `links` and `isInner`
 *                 (true for a block that only works inside another one).
 */
function doxf_get_block_cards() {
	$links = doxf_get_links();
	$cards = array();

	foreach ( array( 'x-posts', 'x-post', 'follow' ) as $slug ) {
		$block = WP_Block_Type_Registry::get_instance()->get_registered( 'easy-twitter-feed-widget/' . $slug );

		if ( $block ) {
			$is_inner = ! empty( $block->parent );
			$cards[]  = array(
				'name'        => $block->name,
				// The brand in the editor's block names is not needed on our own page.
				'title'       => str_replace( ' (DesignOrbital)', '', $block->title ),
				'description' => $block->description,
				'links'       => $is_inner ? array() : $links,
				'isInner'     => $is_inner,
			);
		}
	}

	return $cards;
}
