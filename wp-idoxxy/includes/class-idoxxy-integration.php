<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Idoxxy_Integration {

	public function __construct() {
		add_action( 'user_register', array( $this, 'handle_user_registration' ), 10, 1 );
		add_action( 'woocommerce_new_order', array( $this, 'handle_new_order' ), 10, 1 );
	}

	public function handle_user_registration( $user_id ) {
		$user = get_user_by( 'id', $user_id );
		$group_ids = array();

		if ( isset( $_POST['idoxxy_path'] ) && ! empty( $_POST['idoxxy_path'] ) ) {
			// Verify nonce if a path is provided.
			if ( ! isset( $_POST['idoxxy_registration_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['idoxxy_registration_nonce'] ) ), 'idoxxy_form_registration' ) ) {
				Idoxxy_Logger::log( 'Idoxxy: Nonce verification failed for path-based registration.' );
				// Decide if we should stop or fallback. For now, we fallback.
			} else {
				$path_key = sanitize_text_field( wp_unslash( $_POST['idoxxy_path'] ) );
				$mappings = get_option( 'wp_idoxxy_path_mappings', array() );

				foreach ( $mappings as $mapping ) {
					if ( $mapping['key'] === $path_key ) {
						$group_ids = $mapping['groups'];
						Idoxxy_Logger::log( 'Idoxxy: Found path mapping for key: ' . $path_key );
						break;
					}
				}
			}
		}

		// If no specific path mapping was found, use the fallback.
		if ( empty( $group_ids ) ) {
			$group_ids = get_option( 'wp_idoxxy_user_registration_groups' );
		}

		if ( empty( $group_ids ) ) {
			Idoxxy_Logger::log( 'Idoxxy: No groups selected for user registration.' );
			return;
		}

		$this->add_customer_to_groups( $user->user_email, $user->first_name, $user->last_name, $group_ids );
	}

	public function handle_new_order( $order_id ) {
		$order = wc_get_order( $order_id );
		$group_ids = array();

		// Nonce check for WooCommerce checkout is more complex and should be implemented carefully.
		// We assume for now that if the field is present, it was added securely.
		if ( isset( $_POST['idoxxy_path'] ) && ! empty( $_POST['idoxxy_path'] ) ) {
			$path_key = sanitize_text_field( wp_unslash( $_POST['idoxxy_path'] ) );
			$mappings = get_option( 'wp_idoxxy_path_mappings', array() );

			foreach ( $mappings as $mapping ) {
				if ( $mapping['key'] === $path_key ) {
					$group_ids = $mapping['groups'];
					Idoxxy_Logger::log( 'Idoxxy: Found path mapping for key: ' . $path_key );
					break;
				}
			}
		}

		// If no specific path mapping was found, use the fallback.
		if ( empty( $group_ids ) ) {
			$group_ids = get_option( 'wp_idoxxy_new_order_groups' );
		}

		if ( empty( $group_ids ) ) {
			Idoxxy_Logger::log( 'Idoxxy: No groups selected for new order.' );
			return;
		}

		$this->add_customer_to_groups( $order->get_billing_email(), $order->get_billing_first_name(), $order->get_billing_last_name(), $group_ids );
	}

	private function add_customer_to_groups( $email, $first_name, $last_name, $group_ids ) {
		$api_client = new Idoxxy_API_Client();

		// 1. Get or create customer.
		$customer = $api_client->get_customer_by_email( $email );
		if ( ! $customer ) {
			Idoxxy_Logger::log( 'Idoxxy: Customer not found, creating new one.' );
			$customer = $api_client->create_customer( $email, $first_name, $last_name );
		}

		if ( empty( $customer['id'] ) ) {
			Idoxxy_Logger::log( 'Idoxxy: Failed to get or create customer.' );
			return;
		}
		$customer_id = $customer['id'];

		// 2. Add customer to selected groups.
		foreach ( (array) $group_ids as $group_id ) {
			Idoxxy_Logger::log( 'Idoxxy: Adding customer ' . $customer_id . ' to group ' . $group_id );
			$result = $api_client->add_customer_to_group( $group_id, $customer_id );
			if ( ! $result ) {
				Idoxxy_Logger::log( 'Idoxxy: Failed to add customer to group ' . $group_id );
			}
		}

		Idoxxy_Logger::log( 'Idoxxy: Finished adding customer to groups.' );
	}
}
