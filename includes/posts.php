<?php
/**
 * Reads one post from X's free embed service, for the editor only. The result
 * is saved in the block, so visitors never cause a request to X.
 *
 * @package EasyTwitterFeedWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cleans an X username.
 *
 * @param mixed $handle Username, with or without the "@", or a profile link.
 * @return string Username without "@"; empty when it is not valid.
 */
function doxf_sanitize_handle( $handle ) {
	$handle = is_string( $handle ) ? trim( $handle ) : '';
	$handle = preg_replace( '#^(https?://)?(www\.|mobile\.)?(x|twitter)\.com/#i', '', $handle );
	$handle = preg_replace( '#[/?].*$#', '', ltrim( $handle, '@' ) );

	return preg_match( '/^\w{1,20}$/', $handle ) ? $handle : '';
}

/**
 * Turns the link of a post into its standard form.
 *
 * @param mixed $url Link of a post on x.com or twitter.com.
 * @return string Link; empty when it is not the link of a post.
 */
function doxf_normalize_post_url( $url ) {
	$pattern = '#^(?:https?://)?(?:www\.|mobile\.)?(?:x|twitter)\.com/(?:i/web|(\w{1,20}))/status(?:es)?/(\d{1,20})(?:[/?\#].*)?$#i';

	if ( ! is_string( $url ) || ! preg_match( $pattern, trim( $url ), $match ) ) {
		return '';
	}

	return 'https://x.com/' . ( $match[1] ? $match[1] : 'i' ) . '/status/' . $match[2];
}

/**
 * Keeps only the links and line breaks of a post's text.
 *
 * @param mixed $text Post text.
 * @return string Safe HTML.
 */
function doxf_kses_post_text( $text ) {
	return wp_kses(
		is_string( $text ) ? $text : '',
		array(
			'a'  => array( 'href' => true ),
			'br' => array(),
		),
		array( 'http', 'https' )
	);
}

/**
 * Reads the parts of a post from the HTML of X's embed service.
 *
 * @param array $data Decoded answer.
 * @return array|null Post, or null when the answer is not a post.
 */
function doxf_parse_post( $data ) {
	if (
		empty( $data['html'] ) || empty( $data['url'] ) || empty( $data['author_url'] )
		|| ! preg_match( '#<p([^>]*)>(.*?)</p>.*<a [^>]*>([^<]+)</a>\s*</blockquote>#s', $data['html'], $match )
	) {
		return null;
	}

	$url    = doxf_normalize_post_url( $data['url'] );
	$handle = doxf_sanitize_handle( $data['author_url'] );
	$text   = trim( doxf_kses_post_text( $match[2] ) );
	$media  = '';

	if ( ! $url || ! $handle ) {
		return null;
	}

	// The address of a photo or video at the end of the text gets its own link.
	if ( preg_match( '#\s*<a href="(https://t\.co/\w+)">pic\.(?:twitter|x)\.com/[^<]*</a>$#', $text, $link ) ) {
		$media = $link[1];
		$text  = substr( $text, 0, -strlen( $link[0] ) );
	}

	$time = strtotime( $match[3] . ' UTC' );

	return array(
		'url'      => $url,
		'name'     => sanitize_text_field( html_entity_decode( $data['author_name'] ?? $handle, ENT_QUOTES, 'UTF-8' ) ),
		'handle'   => $handle,
		// Without the tracking part of hashtag and profile links.
		'text'     => preg_replace( '#(\?|&amp;|&)(src|ref_src)=[^"&]*#', '', $text ),
		'date'     => $time ? gmdate( 'Y-m-d', $time ) : '',
		'lang'     => preg_match( '#lang="([A-Za-z-]{2,12})"#', $match[1], $lang ) ? $lang[1] : '',
		'mediaUrl' => $media,
	);
}

/**
 * Gets a post from X.
 *
 * @param string $url Link from doxf_normalize_post_url().
 * @return array|WP_Error Post or error.
 */
function doxf_fetch_post( $url ) {
	$response = wp_safe_remote_get(
		add_query_arg(
			array(
				'url'         => rawurlencode( $url ),
				'omit_script' => 1,
				'dnt'         => 1,
			),
			'https://publish.x.com/oembed'
		),
		array(
			'timeout'             => 10,
			'limit_response_size' => 100 * KB_IN_BYTES,
			// WordPress adds the site's address by default; X does not need it.
			'user-agent'          => 'WordPress',
		)
	);
	$code     = wp_remote_retrieve_response_code( $response );

	if ( in_array( $code, array( 403, 404 ), true ) ) {
		return new WP_Error(
			'doxf_post_not_found',
			__( 'X did not find this post. It may be deleted or private.', 'easy-twitter-feed-widget' ),
			array( 'status' => 404 )
		);
	}

	$data = 200 === $code ? json_decode( wp_remote_retrieve_body( $response ), true ) : null;
	$post = is_array( $data ) ? doxf_parse_post( $data ) : null;

	return $post ? $post : new WP_Error(
		'doxf_no_answer',
		__( 'X did not answer. Please try again in a moment.', 'easy-twitter-feed-widget' ),
		array( 'status' => 502 )
	);
}

/**
 * Registers the editor's route.
 */
function doxf_register_routes() {
	register_rest_route(
		'doxf/v1',
		'/post',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'doxf_rest_get_post',
			'permission_callback' => static function () {
				return current_user_can( 'edit_posts' );
			},
			'args'                => array(
				'url' => array(
					'description' => __( 'Link of a post on X.', 'easy-twitter-feed-widget' ),
					'type'        => 'string',
					'required'    => true,
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'doxf_register_routes' );

/**
 * Answers the editor's request.
 *
 * @param WP_REST_Request $request Request.
 * @return array|WP_Error Post or error.
 */
function doxf_rest_get_post( $request ) {
	$url = doxf_normalize_post_url( $request['url'] );

	return $url ? doxf_fetch_post( $url ) : new WP_Error(
		'doxf_wrong_link',
		__( 'This is not the link of a post on X.', 'easy-twitter-feed-widget' ),
		array( 'status' => 400 )
	);
}
