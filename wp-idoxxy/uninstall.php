<?php

// If uninstall not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Delete options.
delete_option( 'wp_idoxxy_api_key' );
delete_option( 'wp_idoxxy_user_registration_groups' );
delete_option( 'wp_idoxxy_new_order_groups' );
delete_option( 'wp_idoxxy_path_mappings' );

// Note: Transients for user groups (`_transient_idoxxy_user_groups_*`) will expire automatically.
// A direct DB query to delete them is avoided to comply with plugin guidelines.