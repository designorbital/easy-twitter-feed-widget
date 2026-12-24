<?php
/**
 * Ready designs for the blocks, shown by their Choose and Change design
 * buttons and in the inserter's Patterns tab.
 *
 * The example posts are real, public posts of space missions: X does not allow
 * made-up ones.
 *
 * @package EasyTwitterFeedWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the example posts.
 *
 * @return array[] Attributes of the X Post block.
 */
function doxf_get_example_posts() {
	return array(
		array(
			'url'    => 'https://x.com/MarsCuriosity/status/232348380431544320',
			'name'   => 'Curiosity Rover',
			'handle' => 'MarsCuriosity',
			'text'   => 'I&#039;m safely on the surface of Mars. GALE CRATER I AM IN YOU!!! <a href="https://x.com/hashtag/MSL">#MSL</a>',
			'date'   => '2012-08-06',
			'lang'   => 'en',
		),
		array(
			'url'    => 'https://x.com/Philae2014/status/532564514051735552',
			'name'   => 'Philae Lander',
			'handle' => 'Philae2014',
			'text'   => 'Touchdown! My new address: 67P! <a href="https://x.com/hashtag/CometLanding">#CometLanding</a>',
			'date'   => '2014-11-12',
			'lang'   => 'en',
		),
		array(
			'url'    => 'https://x.com/MarsPhoenix/status/839088619',
			'name'   => 'MarsPhoenix',
			'handle' => 'MarsPhoenix',
			'text'   => 'Are you ready to celebrate?  Well, get ready: We have ICE!!!!! Yes, ICE, *WATER ICE* on Mars!  w00t!!!  Best day ever!!',
			'date'   => '2008-06-20',
			'lang'   => 'en',
		),
	);
}

/**
 * Returns the markup of an X Posts block.
 *
 * @param array $attributes Block attributes.
 * @param int   $count      Number of example posts.
 * @return string Block markup.
 */
function doxf_pattern_posts( $attributes, $count ) {
	$posts = '';

	foreach ( array_slice( doxf_get_example_posts(), 0, $count ) as $post ) {
		$posts .= get_comment_delimited_block_content( 'easy-twitter-feed-widget/x-post', $post, '' ) . "\n\n";
	}

	return get_comment_delimited_block_content( 'easy-twitter-feed-widget/x-posts', $attributes, "\n" . rtrim( $posts ) . "\n" );
}

/**
 * Returns the markup of a Follow on X block.
 *
 * @param string $style Block style; empty for the default one.
 * @param string $text  Text.
 * @return string Block markup.
 */
function doxf_pattern_follow( $style, $text ) {
	return get_comment_delimited_block_content(
		'easy-twitter-feed-widget/follow',
		array_filter(
			array(
				'handle'     => 'WordPress',
				'name'       => 'WordPress',
				'text'       => $text,
				// Previews do not show the button's placeholder.
				'buttonText' => esc_html__( 'Follow', 'easy-twitter-feed-widget' ),
				'className'  => $style ? 'is-style-' . $style : '',
			)
		),
		''
	);
}

/**
 * Returns the designs.
 *
 * @return array[] Designs keyed by name: `title`, `content` and `block`.
 */
function doxf_get_patterns() {
	$grid = static function ( $columns ) {
		return array(
			'type'               => 'grid',
			'columnCount'        => $columns,
			'minimumColumnWidth' => '16rem',
		);
	};
	$list = array(
		'type'           => 'flex',
		'orientation'    => 'vertical',
		'justifyContent' => 'stretch',
	);
	$text = esc_html__( 'News, releases and stories from the WordPress community.', 'easy-twitter-feed-widget' );

	$posts = array(
		'posts-cards'   => array(
			'title'   => __( 'X posts: cards in columns', 'easy-twitter-feed-widget' ),
			'content' => doxf_pattern_posts( array( 'layout' => $grid( 3 ) ), 3 ),
		),
		'posts-soft'    => array(
			'title'   => __( 'X posts: soft cards', 'easy-twitter-feed-widget' ),
			'content' => doxf_pattern_posts(
				array(
					'className' => 'is-style-soft',
					'layout'    => $grid( 2 ),
				),
				2
			),
		),
		'posts-lines'   => array(
			'title'   => __( 'X posts: list with lines', 'easy-twitter-feed-widget' ),
			'content' => doxf_pattern_posts(
				array(
					'className' => 'is-style-lines',
					'layout'    => $list,
				),
				3
			),
		),
		'posts-bubbles' => array(
			'title'   => __( 'X posts: speech bubbles', 'easy-twitter-feed-widget' ),
			'content' => doxf_pattern_posts(
				array(
					'className' => 'is-style-bubble',
					'layout'    => $grid( 2 ),
				),
				2
			),
		),
		'posts-quote'   => array(
			'title'   => __( 'X posts: one large post', 'easy-twitter-feed-widget' ),
			'content' => doxf_pattern_posts(
				array(
					'className' => 'is-style-quote',
					'layout'    => $list,
				),
				1
			),
		),
		'posts-compact' => array(
			'title'   => __( 'X posts: small list for a sidebar', 'easy-twitter-feed-widget' ),
			'content' => doxf_pattern_posts(
				array(
					'className' => 'is-style-compact',
					'layout'    => $list,
				),
				3
			),
		),
	);

	$follow = array(
		'follow-card'     => array(
			'title'   => __( 'Follow on X: card', 'easy-twitter-feed-widget' ),
			'content' => doxf_pattern_follow( '', $text ),
		),
		'follow-centered' => array(
			'title'   => __( 'Follow on X: centered', 'easy-twitter-feed-widget' ),
			'content' => doxf_pattern_follow( 'centered', $text ),
		),
		'follow-soft'     => array(
			'title'   => __( 'Follow on X: soft card', 'easy-twitter-feed-widget' ),
			'content' => doxf_pattern_follow( 'soft', $text ),
		),
		'follow-dark'     => array(
			'title'   => __( 'Follow on X: dark card', 'easy-twitter-feed-widget' ),
			'content' => doxf_pattern_follow( 'dark', $text ),
		),
		'follow-line'     => array(
			'title'   => __( 'Follow on X: one line', 'easy-twitter-feed-widget' ),
			'content' => doxf_pattern_follow( 'line', '' ),
		),
		'follow-button'   => array(
			'title'   => __( 'Follow on X: button only', 'easy-twitter-feed-widget' ),
			'content' => doxf_pattern_follow( 'button', '' ),
		),
	);

	$with_block = static function ( $patterns, $block ) {
		foreach ( $patterns as $name => $pattern ) {
			$patterns[ $name ]['block'] = $block;
		}
		return $patterns;
	};

	return array_merge( $with_block( $posts, 'x-posts' ), $with_block( $follow, 'follow' ) );
}

/**
 * Registers the designs.
 */
function doxf_register_patterns() {
	register_block_pattern_category( 'easy-twitter-feed-widget', array( 'label' => __( 'X Posts', 'easy-twitter-feed-widget' ) ) );

	foreach ( doxf_get_patterns() as $name => $pattern ) {
		register_block_pattern(
			'easy-twitter-feed-widget/' . $name,
			array(
				'title'         => $pattern['title'],
				'content'       => $pattern['content'],
				'categories'    => array( 'easy-twitter-feed-widget' ),
				'blockTypes'    => array( 'easy-twitter-feed-widget/' . $pattern['block'] ),
				'viewportWidth' => 'x-posts' === $pattern['block'] ? 900 : 480,
			)
		);
	}
}
add_action( 'init', 'doxf_register_patterns' );
