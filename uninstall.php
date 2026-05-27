<?php

/**
 *
 * @link       https://catchplugins.com
 * @since      1.0
 *
 * @package    Hide_Archive_Label
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$option_name = 'hide_archive_label_options'; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- file-scope variable in uninstall.php; no class context available.

delete_option( $option_name );

// For site options in Multisite
delete_site_option( $option_name );
