<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Idoxxy_Admin {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	public function add_admin_menu() {
		add_options_page(
			__( 'WP Idoxxy Settings', 'wp-idoxxy' ),
			__( 'WP Idoxxy', 'wp-idoxxy' ),
			'manage_options',
			'wp-idoxxy',
			array( $this, 'settings_page' )
		);
	}

	public function settings_page() {
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'wp_idoxxy' );
				do_settings_sections( 'wp_idoxxy' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	public function register_settings() {
		register_setting( 'wp_idoxxy', 'wp_idoxxy_api_key' );
		register_setting( 'wp_idoxxy', 'wp_idoxxy_user_registration_document_id' );
		register_setting( 'wp_idoxxy', 'wp_idoxxy_new_order_document_id' );

		add_settings_section(
			'wp_idoxxy_api_settings',
			__( 'API Settings', 'wp-idoxxy' ),
			'__return_false',
			'wp_idoxxy'
		);

		add_settings_field(
			'wp_idoxxy_api_key',
			__( 'API Key', 'wp-idoxxy' ),
			array( $this, 'render_api_key_field' ),
			'wp_idoxxy',
			'wp_idoxxy_api_settings'
		);

		add_settings_section(
			'wp_idoxxy_document_ids',
			__( 'Document IDs', 'wp-idoxxy' ),
			'__return_false',
			'wp_idoxxy'
		);

		add_settings_field(
			'wp_idoxxy_user_registration_document_id',
			__( 'User Registration Document ID', 'wp-idoxxy' ),
			array( $this, 'render_user_registration_document_id_field' ),
			'wp_idoxxy',
			'wp_idoxxy_document_ids'
		);

		add_settings_field(
			'wp_idoxxy_new_order_document_id',
			__( 'New Order Document ID', 'wp-idoxxy' ),
			array( $this, 'render_new_order_document_id_field' ),
			'wp_idoxxy',
			'wp_idoxxy_document_ids'
		);
	}

	public function render_api_key_field() {
		$api_key = get_option( 'wp_idoxxy_api_key' );
		?><input type="text" name="wp_idoxxy_api_key" value="<?php echo esc_attr( $api_key ); ?>" class="regular-text"><?php
	}

	public function render_user_registration_document_id_field() {
		$document_id = get_option( 'wp_idoxxy_user_registration_document_id' );
		?><input type="text" name="wp_idoxxy_user_registration_document_id" value="<?php echo esc_attr( $document_id ); ?>" class="regular-text"><?php
	}

	public function render_new_order_document_id_field() {
		$document_id = get_option( 'wp_idoxxy_new_order_document_id' );
		?><input type="text" name="wp_idoxxy_new_order_document_id" value="<?php echo esc_attr( $document_id ); ?>" class="regular-text"><?php
	}
}
