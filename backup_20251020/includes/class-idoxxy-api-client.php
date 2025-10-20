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
		$response = $this->_make_request( '/user/filter?email=' . urlencode( $email ) );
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

	public function create_group( $group_name, $customer_id ) {
		$body = array( $customer_id );
		return $this->_make_request( '/groups?groupName=' . urlencode( $group_name ), 'POST', $body );
	}

	public function assign_document_to_group( $document_id, $group_id ) {
		$body = array(
			'groupIds'    => array( $group_id ),
			'customerIds' => array(),
		);
		return $this->_make_request( '/documents/' . $document_id . '/assign-group', 'PUT', $body );
	}
}