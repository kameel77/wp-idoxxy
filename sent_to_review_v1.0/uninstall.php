<?php

// If uninstall not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

// Delete options.
delete_option( 'wp_idoxxy_api_key' );
delete_option( 'wp_idoxxy_user_registration_groups' );
delete_option( 'wp_idoxxy_new_order_groups' );
delete_option( 'wp_idoxxy_path_mappings' );

// Delete transients.
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_idoxxy_user_groups_%'" );
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_idoxxy_user_groups_%'" );
