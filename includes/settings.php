<?php
/**
 * Settings: defaults, reading, and sanitizing the single option `latetally_settings`.
 *
 * @package LateTally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tax years the calculator covers, newest first, with the last day a return still counted as filed on time.
 * Must match YEARS in assets/irs-late-engine.js (test/test.js checks it).
 *
 * @return array Year => 'yyyy-mm-dd'.
 */
function latetally_years() {
	return array(
		2025 => '2026-04-15',
		2024 => '2025-04-15',
		2023 => '2024-04-15',
		2022 => '2023-04-18',
		2021 => '2022-04-18',
	);
}

/**
 * Default settings.
 *
 * @return array
 */
function latetally_defaults() {
	return array(
		'year'        => (int) key( latetally_years() ),
		'show_months' => true,
		'show_relief' => true,
		'note'        => __( 'An estimate, not tax advice: the IRS notice is the final word. Nothing you type is saved or sent anywhere.', 'latetally-federal-tax-penalty-calculator' ),
		'button_url'  => '',
		'button_text' => __( 'Talk to us about your IRS balance', 'latetally-federal-tax-penalty-calculator' ),
	);
}

/**
 * Current settings merged over the defaults.
 *
 * @return array
 */
function latetally_get_settings() {
	$defaults = latetally_defaults();
	$saved    = get_option( 'latetally_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$out = array_merge( $defaults, array_intersect_key( $saved, $defaults ) );
	if ( ! array_key_exists( (int) $out['year'], latetally_years() ) ) {
		$out['year'] = $defaults['year'];
	}
	return $out;
}

/**
 * Sanitizes the settings form.
 *
 * @param mixed $input Raw POSTed option.
 * @return array
 */
function latetally_sanitize( $input ) {
	$d    = latetally_defaults();
	$in   = is_array( $input ) ? $input : array();
	$year = isset( $in['year'] ) ? absint( $in['year'] ) : 0;
	return array(
		'year'        => array_key_exists( $year, latetally_years() ) ? $year : $d['year'],
		'show_months' => ! empty( $in['show_months'] ),
		'show_relief' => ! empty( $in['show_relief'] ),
		'note'        => isset( $in['note'] ) ? sanitize_textarea_field( $in['note'] ) : '',
		'button_url'  => isset( $in['button_url'] ) ? esc_url_raw( trim( $in['button_url'] ) ) : '',
		'button_text' => isset( $in['button_text'] ) && '' !== trim( $in['button_text'] ) ? sanitize_text_field( $in['button_text'] ) : $d['button_text'],
	);
}
