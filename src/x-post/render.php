<?php
/**
 * X Post: prints the card, or X's own embed.
 *
 * @package EasyTwitterFeedWidget
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$doxf_url    = doxf_normalize_post_url( $attributes['url'] );
$doxf_handle = doxf_sanitize_handle( $attributes['handle'] );

if ( ! $doxf_url || ! $doxf_handle ) {
	return;
}

$doxf_name     = $attributes['name'] ? $attributes['name'] : $doxf_handle;
$doxf_text     = doxf_kses_post_text( $attributes['text'] );
$doxf_time     = $attributes['date'] ? strtotime( $attributes['date'] . ' 12:00 UTC' ) : false;
$doxf_date     = $doxf_time ? wp_date( get_option( 'date_format' ), $doxf_time, new DateTimeZone( 'UTC' ) ) : '';
$doxf_lang     = $attributes['lang'] ? ' lang="' . esc_attr( $attributes['lang'] ) . '"' : '';
$doxf_is_embed = 'embed' === ( $block->context['doxf/display'] ?? '' );
$doxf_wrapper  = get_block_wrapper_attributes( array( 'class' => $doxf_is_embed ? 'doxf-post is-embed' : 'doxf-post' ) );

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above, by core and by the doxf_get_… functions.
if ( $doxf_is_embed ) {
	$doxf_theme = 'dark' === ( $block->context['doxf/embedTheme'] ?? '' ) ? 'dark' : 'light';

	doxf_enqueue_x_script();

	// X's script replaces this quote; without the script it stays readable.
	printf(
		'<div %1$s><blockquote class="twitter-tweet" data-dnt="true" data-theme="%2$s"><p%3$s dir="auto">%4$s</p>&mdash; %5$s (@%6$s) <a href="%7$s">%8$s</a></blockquote></div>',
		$doxf_wrapper,
		$doxf_theme,
		$doxf_lang,
		$doxf_text,
		esc_html( $doxf_name ),
		esc_html( $doxf_handle ),
		// X's script knows both addresses; this is the older one.
		esc_url( str_replace( 'https://x.com/', 'https://twitter.com/', $doxf_url ) ),
		$doxf_date ? esc_html( $doxf_date ) : esc_html__( 'View on X', 'easy-twitter-feed-widget' )
	);

	return;
}

printf(
	'<div %1$s><div class="doxf-post__header">%2$s%3$s</div><div class="doxf-post__text"%4$s dir="auto">%5$s</div>%6$s<div class="doxf-post__footer">%7$s%8$s</div></div>',
	$doxf_wrapper,
	doxf_get_link(
		'https://x.com/' . $doxf_handle,
		doxf_get_picture( $attributes, esc_html( mb_substr( $doxf_name, 0, 1 ) ) ) . '<span><span class="doxf-name">' . esc_html( $doxf_name ) . '</span><span class="doxf-handle">@' . esc_html( $doxf_handle ) . '</span></span>',
		'doxf-post__author'
	),
	doxf_get_logo(),
	$doxf_lang,
	str_replace( '<a ', '<a target="_blank" rel="nofollow noopener" ', $doxf_text ),
	$attributes['mediaUrl'] ? doxf_get_link( $attributes['mediaUrl'], esc_html__( 'View photo or video on X', 'easy-twitter-feed-widget' ), 'doxf-post__media' ) : '',
	$doxf_date ? doxf_get_link( $doxf_url, '<time datetime="' . esc_attr( $attributes['date'] ) . '">' . esc_html( $doxf_date ) . '</time>', 'doxf-post__date' ) : '',
	doxf_get_link( $doxf_url, esc_html__( 'View on X', 'easy-twitter-feed-widget' ), 'doxf-post__view' )
);
// phpcs:enable
