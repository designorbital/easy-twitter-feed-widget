<?php
/**
 * Follow on X: prints the card.
 *
 * @package EasyTwitterFeedWidget
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$doxf_card = doxf_get_follow_card( $attributes );

if ( ! $doxf_card ) {
	return;
}

printf(
	'<div %1$s>%2$s</div>',
	get_block_wrapper_attributes( array( 'class' => 'doxf-follow' ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core.
	$doxf_card // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped where it is made.
);
