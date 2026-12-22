<?php
/**
 * Removes the plugin's single option when the plugin is deleted.
 *
 * @package LateTally
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'latetally_settings' );
