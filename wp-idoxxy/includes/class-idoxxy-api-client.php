<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Idoxxy_API_Client {

	private $api_key;
	private $api_url = 'https://api.idoxxy.com';

	public function __construct() {
		$this->api_key = get_option( 'wp_idoxxy_api_key' );
	}

	private function _make_request( $endpoint, $method = 'GET', $body = array() ) {
		$url = $this->api_url . $endpoint;
		Idoxxy_Logger::log( 'Idoxxy API Request: ' . $method . ' ' . $url );
		if ( ! empty( $body ) ) {
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_print_r
			Idoxxy_Logger::log( 'Idoxxy API Request Body: ' . print_r( $body, true ) );
		}

		$args = array(
			'method'  => $method,
			'headers' => array(
				'X-API-KEY'    => $this->api_key,
				'Content-Type' => 'application/json',
			),
		);

		if ( ! empty( $body ) ) {
			$args['body'] = json_encode( $body );
		}

		$response = wp_remote_request( $url, $args );

		if ( is_wp_error( $response ) ) {
			Idoxxy_Logger::log( 'Idoxxy API WP Error: ' . $response->get_error_message() );
			return false;
		}

		$response_code = wp_remote_retrieve_response_code( $response );
		$response_body = wp_remote_retrieve_body( $response );

		Idoxxy_Logger::log( 'Idoxxy API Response Code: ' . $response_code );
		Idoxxy_Logger::log( 'Idoxxy API Response Body: ' . $response_body );

		if ( $response_code >= 400 ) {
			return false;
		}

		return json_decode( $response_body, true );
	}

	public function get_customer_by_email( $email ) {
		$response = $this->_make_request( '/groups/list-customers-with-groups?searchQuery=' . urlencode( $email ) );
		if ( ! empty( $response['content'] ) ) {
			return $response['content'][0];
		}
		return false;
	}

	public function create_customer( $email, $first_name, $last_name ) {
		$body = array(
			'email'     => $email,
			'firstName' => $first_name,
			'lastName'  => $last_name,
		);
		return $this->_make_request( '/customer', 'POST', $body );
	}

	public function get_groups() {
		$response = $this->_make_request( '/groups/search?pageable.page=0&pageable.size=100' );
		if ( isset( $response['content'] ) ) {
			return $response['content'];
		}
		return array();
	}

	public function get_group( $group_id ) {
		return $this->_make_request( '/groups/' . $group_id );
	}

	public function add_customer_to_group( $group_id, $customer_id ) {
		$group = $this->get_group( $group_id );
		if ( ! $group ) {
			return false;
		}

		$customer_ids = wp_list_pluck( $group['customers'], 'id' );
		if ( in_array( $customer_id, $customer_ids ) ) {
			Idoxxy_Logger::log( 'Idoxxy: Customer ' . $customer_id . ' is already in group ' . $group_id );
			return true; // Already in group.
		}

		$customer_ids[] = $customer_id;

		$body = array(
			'customerIds' => array_values( $customer_ids ),
		);

		return $this->_make_request( '/groups/' . $group_id, 'PUT', $body );
	}

	public function remove_customer_from_group( $group_id, $customer_id ) {
		$group = $this->get_group( $group_id );
		if ( ! $group ) {
			return false;
		}

		$customer_ids = wp_list_pluck( $group['customers'], 'id' );
		if ( ! in_array( $customer_id, $customer_ids ) ) {
			Idoxxy_Logger::log( 'Idoxxy: Customer ' . $customer_id . ' is not in group ' . $group_id );
			return true; // Not in group.
		}

		$customer_ids = array_diff( $customer_ids, array( $customer_id ) );

		$body = array(
			'customerIds' => array_values( $customer_ids ),
		);

		return $this->_make_request( '/groups/' . $group_id, 'PUT', $body );
	}
}