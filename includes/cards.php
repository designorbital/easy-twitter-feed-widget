<?php
/**
 * The parts the blocks and the old widget share. Every function returns
 * escaped HTML.
 *
 * @package EasyTwitterFeedWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the X logo.
 *
 * @return string SVG.
 */
function doxf_get_logo() {
	return '<svg class="doxf-logo" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M13.982 10.622 20.54 3h-1.554l-5.693 6.618L8.745 3H3.5l6.876 10.007L3.5 21h1.554l6.012-6.989L15.868 21h5.245l-7.131-10.378Zm-2.128 2.474-.697-.997-5.543-7.93H8l4.474 6.4.697.996 5.815 8.318h-2.387l-4.745-6.787Z" /></svg>';
}

/**
 * Returns a link that opens X in a new tab.
 *
 * @param string $url       Address.
 * @param string $content   Escaped HTML.
 * @param string $css_class Class names.
 * @return string Link.
 */
function doxf_get_link( $url, $content, $css_class ) {
	return sprintf(
		'<a class="%1$s" href="%2$s" target="_blank" rel="nofollow noopener">%3$s<span class="screen-reader-text"> %4$s</span></a>',
		esc_attr( $css_class ),
		esc_url( $url ),
		$content,
		esc_html__( '(opens in a new tab)', 'easy-twitter-feed-widget' )
	);
}

/**
 * Returns a round picture, or what stands in for it.
 *
 * @param array  $attributes Block attributes with `avatarId` and `avatarUrl`.
 * @param string $fallback   Escaped HTML shown without a picture.
 * @return string HTML.
 */
function doxf_get_picture( $attributes, $fallback ) {
	$attr  = array(
		'class' => 'doxf-picture',
		'alt'   => '',
	);
	$image = empty( $attributes['avatarId'] ) ? '' : wp_get_attachment_image( (int) $attributes['avatarId'], 'thumbnail', false, $attr );

	if ( ! $image && ! empty( $attributes['avatarUrl'] ) ) {
		$image = sprintf( '<img class="doxf-picture" src="%s" alt="" loading="lazy" decoding="async" />', esc_url( $attributes['avatarUrl'] ) );
	}

	return $image ? $image : '<span class="doxf-picture" aria-hidden="true">' . $fallback . '</span>';
}

/**
 * Returns the inside of a Follow on X card.
 *
 * @param array $attributes `handle`, `name`, `text`, `buttonText`, `avatarId` and `avatarUrl`.
 * @return string HTML; empty without a valid username.
 */
function doxf_get_follow_card( $attributes ) {
	$handle = doxf_sanitize_handle( $attributes['handle'] ?? '' );

	if ( ! $handle ) {
		return '';
	}

	$name   = trim( wp_strip_all_tags( $attributes['name'] ?? '' ) );
	$text   = trim( wp_kses( $attributes['text'] ?? '', 'data' ) );
	$button = trim( wp_strip_all_tags( $attributes['buttonText'] ?? '' ) );

	if ( ! $button ) {
		$button = __( 'Follow', 'easy-twitter-feed-widget' );
	}

	return sprintf(
		'%1$s<div class="doxf-follow__body">%2$s%3$s</div>%4$s',
		doxf_get_picture( $attributes, doxf_get_logo() ),
		doxf_get_link(
			'https://x.com/' . $handle,
			( $name ? '<span class="doxf-name">' . esc_html( $name ) . '</span>' : '' ) . '<span class="doxf-handle">@' . esc_html( $handle ) . '</span>',
			'doxf-follow__profile'
		),
		$text ? '<p class="doxf-follow__text">' . $text . '</p>' : '',
		doxf_get_link(
			'https://x.com/intent/follow?screen_name=' . $handle,
			doxf_get_logo() . '<span>' . esc_html( $button ) . '</span><span class="screen-reader-text"> @' . esc_html( $handle ) . '</span>',
			'doxf-follow__button wp-element-button'
		)
	);
}

/**
 * Loads X's own script, only on pages that show X's embed.
 */
function doxf_enqueue_x_script() {
	wp_enqueue_script(
		'do-etfw-twitter-widgets',
		'https://platform.twitter.com/widgets.js',
		array(),
		null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- X's file has no version.
		array(
			'strategy'  => 'async',
			'in_footer' => true,
		)
	);
}
