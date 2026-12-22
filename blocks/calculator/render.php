<?php
/**
 * Block render callback.
 *
 * @package LateTally
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo latetally_render( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- latetally_render() escapes its output.
	isset( $attributes['year'] ) ? (string) $attributes['year'] : '',
	get_block_wrapper_attributes( array( 'class' => 'latetally' ) )
);
