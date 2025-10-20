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
		$document_id = get_option( 'wp_idoxxy_user_registration_document_id' );

		if ( empty( $document_id ) ) {
			Idoxxy_Logger::log( 'Idoxxy: User registration document ID is not set.' );
			return;
		}

		$this->process_document_sending( $user->user_email, $user->first_name, $user->last_name, $document_id );
	}

	public function handle_new_order( $order_id ) {
		$order = wc_get_order( $order_id );
		$document_id = get_option( 'wp_idoxxy_new_order_document_id' );

		if ( empty( $document_id ) ) {
			Idoxxy_Logger::log( 'Idoxxy: New order document ID is not set.' );
			return;
		}

		$this->process_document_sending( $order->get_billing_email(), $order->get_billing_first_name(), $order->get_billing_last_name(), $document_id );
	}

	private function process_document_sending( $email, $first_name, $last_name, $document_id ) {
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

		// 2. Create a group for the customer.
		$group_name = 'WP User: ' . $email . ' - ' . uniqid();
		$group = $api_client->create_group( $group_name, $customer_id );

		if ( empty( $group['id'] ) ) {
			Idoxxy_Logger::log( 'Idoxxy: Failed to create group.' );
			return;
		}
		$group_id = $group['id'];

		// 3. Assign document to the group.
		$result = $api_client->assign_document_to_group( $document_id, $group_id );

		if ( ! $result ) {
			Idoxxy_Logger::log( 'Idoxxy: Failed to assign document to group.' );
			return;
		}

		Idoxxy_Logger::log( 'Idoxxy: Document assigned to group successfully.' );
	}
}