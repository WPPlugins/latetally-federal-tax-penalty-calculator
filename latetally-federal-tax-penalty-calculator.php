<?php
/**
 * Plugin Name:       LateTally Federal Tax Penalty Calculator
 * Description:       An IRS late-filing penalty, late-payment penalty and interest calculator for a Form 1040 balance due, for tax preparer, enrolled agent and tax resolution websites. Shortcode [latetally] or the block.
 * Version:           0.1.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Jesse-py
 * Author URI:        https://github.com/Jesse-py
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       latetally-federal-tax-penalty-calculator
 *
 * @package LateTally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LATETALLY_VERSION', '0.1.0' );
define( 'LATETALLY_DIR', plugin_dir_path( __FILE__ ) );
define( 'LATETALLY_URL', plugin_dir_url( __FILE__ ) );

require_once LATETALLY_DIR . 'includes/settings.php';
require_once LATETALLY_DIR . 'includes/render.php';
if ( is_admin() ) {
	require_once LATETALLY_DIR . 'includes/admin.php';
}

/**
 * Registers the front-end assets (enqueued only on pages that show a calculator) and the block.
 */
function latetally_init() {
	wp_register_script( 'latetally-engine', LATETALLY_URL . 'assets/irs-late-engine.js', array(), LATETALLY_VERSION, array( 'in_footer' => true ) );
	wp_register_script( 'latetally', LATETALLY_URL . 'assets/latetally.js', array( 'latetally-engine' ), LATETALLY_VERSION, array( 'in_footer' => true ) );
	wp_register_style( 'latetally', LATETALLY_URL . 'assets/latetally.css', array(), LATETALLY_VERSION );
	add_shortcode( 'latetally', 'latetally_shortcode' );
	register_block_type( LATETALLY_DIR . 'blocks/calculator' );
}
add_action( 'init', 'latetally_init' );

/**
 * Shortcode handler: [latetally] or [latetally year="2024"].
 *
 * @param array|string $atts Shortcode attributes.
 * @return string HTML.
 */
function latetally_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'year' => '' ), $atts, 'latetally' );
	return latetally_render( $atts['year'] );
}

/**
 * Adds a Settings link on the Plugins screen.
 *
 * @param array $links Existing links.
 * @return array
 */
function latetally_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=latetally-federal-tax-penalty-calculator' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'latetally-federal-tax-penalty-calculator' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'latetally_action_links' );
