<?php
/**
 * The classic widget of the versions before 1.0.0. It keeps its ID and
 * settings. X's free timeline often stays empty, so it shows a Follow on X card
 * unless the site owner chooses the timeline.
 *
 * @package EasyTwitterFeedWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once DOXF_DIR . 'includes/class-do-etfw-widget.php';

/**
 * Registers the widget.
 */
function doxf_register_widget() {
	register_widget( 'DO_ETFW_Widget' );
}
add_action( 'widgets_init', 'doxf_register_widget' );

/**
 * Leaves the widget out of the Legacy Widget block's choices: new ones are made
 * with the blocks. Widgets that exist can still be edited.
 *
 * @param string[] $widgets Hidden widget IDs.
 * @return string[] Hidden widget IDs.
 */
function doxf_hide_legacy_widget( $widgets ) {
	$widgets[] = 'do-etfw';

	return $widgets;
}
add_filter( 'widget_types_to_hide_from_legacy_widget_block', 'doxf_hide_legacy_widget' );

/**
 * Returns the widget's options.
 *
 * @return array `display` ("card" or "timeline") and `twitter_script` (bool).
 */
function doxf_get_widget_options() {
	/** This filter exists since version 0.6. */
	$options = apply_filters( 'do_etfw_options', get_option( 'do_etfw_options' ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- kept from older versions.
	$options = is_array( $options ) ? $options : array();

	return array(
		'display'        => 'timeline' === ( $options['display'] ?? '' ) ? 'timeline' : 'card',
		'twitter_script' => ! isset( $options['twitter_script'] ) || (bool) $options['twitter_script'],
	);
}

/**
 * Registers the options, so the admin page can save them.
 */
function doxf_register_widget_options() {
	register_setting(
		'do_etfw_options_group',
		'do_etfw_options',
		array(
			'type'              => 'object',
			'sanitize_callback' => 'doxf_sanitize_widget_options',
			'show_in_rest'      => array(
				'schema' => array(
					'type'       => 'object',
					'properties' => array(
						'display'        => array(
							'type' => 'string',
							'enum' => array( 'card', 'timeline' ),
						),
						'twitter_script' => array(
							'type' => 'integer',
							'enum' => array( 0, 1 ),
						),
					),
				),
			),
		)
	);
}
add_action( 'init', 'doxf_register_widget_options' );

/**
 * Sanitizes the options.
 *
 * @param mixed $value New value.
 * @return array Options.
 */
function doxf_sanitize_widget_options( $value ) {
	$value = is_array( $value ) ? $value : array();

	return array(
		'display'        => 'timeline' === ( $value['display'] ?? '' ) ? 'timeline' : 'card',
		'twitter_script' => ! isset( $value['twitter_script'] ) || $value['twitter_script'] ? 1 : 0,
	);
}

/**
 * Keeps the body class older versions added.
 *
 * @param string[] $classes Body classes.
 * @return string[] Body classes.
 */
function doxf_body_class( $classes ) {
	if ( doxf_get_widget_options()['twitter_script'] ) {
		$classes[] = 'do-etfw';
	}

	return $classes;
}
add_filter( 'body_class', 'doxf_body_class' );
