<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Idoxxy_Admin {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'admin_head', array( $this, 'admin_styles' ) );

		// User profile fields.
		add_action( 'show_user_profile', array( $this, 'show_user_groups_section' ) );
		add_action( 'edit_user_profile', array( $this, 'show_user_groups_section' ) );
		add_action( 'personal_options_update', array( $this, 'save_user_groups' ) );
		add_action( 'edit_user_profile_update', array( $this, 'save_user_groups' ) );

		// Users list columns and bulk actions.
		add_filter( 'manage_users_columns', array( $this, 'add_idoxxy_groups_column' ) );
		add_action( 'manage_users_custom_column', array( $this, 'render_idoxxy_groups_column' ), 10, 3 );
		add_filter( 'bulk_actions-users', array( $this, 'add_idoxxy_bulk_actions' ) );
		add_filter( 'handle_bulk_actions-users', array( $this, 'handle_idoxxy_bulk_actions' ), 10, 3 );
	}

	public function enqueue_scripts( $hook ) {
		// Only load on our settings page.
		if ( 'settings_page_wp-idoxxy' !== $hook ) {
			return;
		}
		wp_enqueue_script( 'idoxxy-admin-js', plugin_dir_url( __FILE__ ) . 'js/idoxxy-admin.js', array( 'jquery' ), WP_IDOXXY_VERSION, true );
	}

	public function admin_styles() {
		?>
		<style>
			select[name^="wp_idoxxy_user_registration_groups"] option:checked,
			select[name^="wp_idoxxy_new_order_groups"] option:checked,
			select[name^="idoxxy_groups[]"] option:checked,
			select[name^="wp_idoxxy_path_mappings"] option:checked {
				background: #90ee90 !important;
				color: #000 !important;
			}
			.idoxxy-mapping-row { margin-bottom: 10px; }
			.idoxxy-mapping-row input, .idoxxy-mapping-row select { vertical-align: middle; }
		</style>
		<?php
	}

	public function add_admin_menu() {
		add_options_page( esc_html__( 'WP Idoxxy Settings', 'wp-idoxxy' ), esc_html__( 'WP Idoxxy', 'wp-idoxxy' ), 'manage_options', 'wp-idoxxy', array( $this, 'settings_page' ) );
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
		$sanitize_array_callback = array( $this, 'sanitize_array_of_text_fields' );

		register_setting( 'wp_idoxxy', 'wp_idoxxy_api_key', 'sanitize_text_field' );
		register_setting( 'wp_idoxxy', 'wp_idoxxy_user_registration_groups', array( 'type' => 'array', 'sanitize_callback' => $sanitize_array_callback ) );
		register_setting( 'wp_idoxxy', 'wp_idoxxy_new_order_groups', array( 'type' => 'array', 'sanitize_callback' => $sanitize_array_callback ) );
		register_setting( 'wp_idoxxy', 'wp_idoxxy_path_mappings', array( 'type' => 'array', 'sanitize_callback' => array( $this, 'sanitize_path_mappings' ) ) );

		add_settings_section( 'wp_idoxxy_api_settings', esc_html__( 'API Settings', 'wp-idoxxy' ), '__return_false', 'wp_idoxxy' );
		add_settings_field( 'wp_idoxxy_api_key', esc_html__( 'API Key', 'wp-idoxxy' ), array( $this, 'render_api_key_field' ), 'wp_idoxxy', 'wp_idoxxy_api_settings' );

		add_settings_section( 'wp_idoxxy_group_settings', esc_html__( 'Default Automatic Group Assignment', 'wp-idoxxy' ), '__return_false', 'wp_idoxxy' );
		add_settings_field( 'wp_idoxxy_user_registration_groups', esc_html__( 'User Registration Groups (Fallback)', 'wp-idoxxy' ), array( $this, 'render_groups_multiselect' ), 'wp_idoxxy', 'wp_idoxxy_group_settings', array( 'option_name' => 'wp_idoxxy_user_registration_groups' ) );
		add_settings_field( 'wp_idoxxy_new_order_groups', esc_html__( 'New Order Groups (Fallback)', 'wp-idoxxy' ), array( $this, 'render_groups_multiselect' ), 'wp_idoxxy', 'wp_idoxxy_group_settings', array( 'option_name' => 'wp_idoxxy_new_order_groups' ) );

		add_settings_section( 'wp_idoxxy_path_mapping_settings', esc_html__( 'Path-Based Group Assignment', 'wp-idoxxy' ), array( $this, 'render_path_mapping_section' ), 'wp_idoxxy' );
		add_settings_field( 'wp_idoxxy_path_mappings', esc_html__( 'Mappings', 'wp-idoxxy' ), array( $this, 'render_path_mapping_fields' ), 'wp_idoxxy', 'wp_idoxxy_path_mapping_settings' );
	}

	public function sanitize_array_of_text_fields( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}
		return array_map( 'sanitize_text_field', $input );
	}

	public function sanitize_path_mappings( $input ) {
		$new_input = array();
		if ( ! empty( $input ) ) {
			foreach ( $input as $mapping ) {
				if ( ! empty( $mapping['key'] ) && ! empty( $mapping['groups'] ) ) {
					$new_input[] = array(
						'key'    => sanitize_text_field( $mapping['key'] ),
						'groups' => array_map( 'sanitize_text_field', (array) $mapping['groups'] ),
					);
				}
			}
		}
		return $new_input;
	}

	public function render_api_key_field() {
		$api_key = get_option( 'wp_idoxxy_api_key' );
		?><input type="text" name="wp_idoxxy_api_key" value="<?php echo esc_attr( $api_key ); ?>" class="regular-text"><?php
	}

	public function render_groups_multiselect( $args ) {
		$option_name = $args['option_name'];
		$selected_groups = (array) get_option( $option_name );
		$api_client = new Idoxxy_API_Client();
		$groups = $api_client->get_groups();
		if ( empty( $groups ) ) {
			echo '<p>' . esc_html__( 'Could not fetch groups from Idoxxy. Please check your API key.', 'wp-idoxxy' ) . '</p>';
			return;
		}
		?>
		<select name="<?php echo esc_attr( $option_name ); ?>[]" multiple class="regular-text">
			<?php foreach ( $groups as $group ) : ?>
				<option value="<?php echo esc_attr( $group['id'] ); ?>" <?php selected( in_array( $group['id'], $selected_groups, true ) ); ?>><?php echo esc_html( $group['groupName'] ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php
	}

	public function render_path_mapping_section() {
		echo '<p>' . esc_html__( 'Define rules to assign users to specific groups based on a hidden `idoxxy_path` field in your registration forms.', 'wp-idoxxy' ) . '</p>';
	}

	public function render_path_mapping_fields() {
		$mappings = get_option( 'wp_idoxxy_path_mappings', array() );
		$api_client = new Idoxxy_API_Client();
		$all_groups = $api_client->get_groups();
		?>
		<div id="idoxxy-mappings-wrapper">
			<?php
			if ( ! empty( $mappings ) ) {
				foreach ( $mappings as $index => $mapping ) {
					$this->render_single_mapping_row( $index, $mapping, $all_groups );
				}
			}
			?>
		</div>
		<button type="button" class="button button-secondary" id="add-idoxxy-mapping"><?php esc_html_e( 'Add Mapping', 'wp-idoxxy' ); ?></button>

		<template id="idoxxy-mapping-template">
			<?php $this->render_single_mapping_row( '__INDEX__', array(), $all_groups ); ?>
		</template>
		<?php
	}

	private function render_single_mapping_row( $index, $mapping, $all_groups ) {
		$key = isset( $mapping['key'] ) ? $mapping['key'] : '';
		$selected_groups = isset( $mapping['groups'] ) ? $mapping['groups'] : array();
		?>
		<div class="idoxxy-mapping-row">
			<input type="text" name="wp_idoxxy_path_mappings[<?php echo esc_attr( $index ); ?>][key]" value="<?php echo esc_attr( $key ); ?>" placeholder="<?php esc_attr_e( 'Path Key', 'wp-idoxxy' ); ?>" />
			<select name="wp_idoxxy_path_mappings[<?php echo esc_attr( $index ); ?>][groups][]" multiple class="regular-text">
				<?php if ( empty( $all_groups ) ) : ?>
					<option disabled><?php esc_html_e( 'Could not fetch groups', 'wp-idoxxy' ); ?></option>
				<?php else : ?>
					<?php foreach ( $all_groups as $group ) : ?>
						<option value="<?php echo esc_attr( $group['id'] ); ?>" <?php selected( in_array( $group['id'], $selected_groups, true ) ); ?>><?php echo esc_html( $group['groupName'] ); ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
			<button type="button" class="button button-secondary remove-idoxxy-mapping"><?php esc_html_e( 'Remove', 'wp-idoxxy' ); ?></button>
		</div>
		<?php
	}

	public function show_user_groups_section( $user ) {
		?>
		<h2><?php esc_html_e( 'Idoxxy Groups', 'wp-idoxxy' ); ?></h2>
		<table class="form-table">
			<tr>
				<th><label for="idoxxy_groups"><?php esc_html_e( 'Assigned Groups', 'wp-idoxxy' ); ?></label></th>
				<td>
					<?php
					wp_nonce_field( 'idoxxy_save_user_groups', 'idoxxy_user_groups_nonce' );
					$api_client = new Idoxxy_API_Client();
					$customer = $api_client->get_customer_by_email( $user->user_email );
					$all_groups = $api_client->get_groups();
					$user_groups = ! empty( $customer['customerGroups'] ) ? wp_list_pluck( $customer['customerGroups'], 'id' ) : array();
					if ( empty( $all_groups ) ) {
						echo '<p>' . esc_html__( 'Could not fetch groups from Idoxxy.', 'wp-idoxxy' ) . '</p>';
						return;
					}
					?>
					<select name="idoxxy_groups[]" multiple class="regular-text">
						<?php foreach ( $all_groups as $group ) : ?>
							<option value="<?php echo esc_attr( $group['id'] ); ?>" <?php selected( in_array( $group['id'], $user_groups, true ) ); ?>><?php echo esc_html( $group['groupName'] ); ?></option>
						<?php endforeach; ?>
					</select>
					<p class="description"><?php esc_html_e( 'Select the groups this user should belong to in Idoxxy.', 'wp-idoxxy' ); ?></p>
				</td>
			</tr>
		</table>
		<?php
	}

	public function save_user_groups( $user_id ) {
		if ( ! isset( $_POST['idoxxy_user_groups_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['idoxxy_user_groups_nonce'] ) ), 'idoxxy_save_user_groups' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_user', $user_id ) ) {
			return;
		}
		$user = get_user_by( 'id', $user_id );
		$api_client = new Idoxxy_API_Client();
		$customer = $api_client->get_customer_by_email( $user->user_email );
		if ( ! $customer ) {
			$customer = $api_client->create_customer( $user->user_email, $user->first_name, $user->last_name );
		}
		if ( empty( $customer['id'] ) ) {
			return;
		}
		$customer_id = $customer['id'];
		$current_group_ids = ! empty( $customer['customerGroups'] ) ? wp_list_pluck( $customer['customerGroups'], 'id' ) : array();
		$new_group_ids = isset( $_POST['idoxxy_groups'] ) ? $this->sanitize_array_of_text_fields( wp_unslash( $_POST['idoxxy_groups'] ) ) : array();
		$groups_to_add = array_diff( $new_group_ids, $current_group_ids );
		$groups_to_remove = array_diff( $current_group_ids, $new_group_ids );
		foreach ( $groups_to_add as $group_id ) {
			$api_client->add_customer_to_group( $group_id, $customer_id );
		}
		foreach ( $groups_to_remove as $group_id ) {
			$api_client->remove_customer_from_group( $group_id, $customer_id );
		}
		delete_transient( 'idoxxy_user_groups_' . $user_id );
	}

	public function add_idoxxy_groups_column( $columns ) {
		$columns['idoxxy_groups'] = esc_html__( 'Idoxxy Groups', 'wp-idoxxy' );
		return $columns;
	}

	public function render_idoxxy_groups_column( $value, $column_name, $user_id ) {
		if ( 'idoxxy_groups' === $column_name ) {
			$user = get_user_by( 'id', $user_id );
			$transient_key = 'idoxxy_user_groups_' . $user_id;
			$groups = get_transient( $transient_key );
			if ( false === $groups ) {
				$api_client = new Idoxxy_API_Client();
				$customer = $api_client->get_customer_by_email( $user->user_email );
				$groups = ! empty( $customer['customerGroups'] ) ? wp_list_pluck( $customer['customerGroups'], 'groupName' ) : array();
				set_transient( $transient_key, $groups, HOUR_IN_SECONDS );
			}
			return esc_html( implode( ', ', $groups ) );
		}
		return esc_html( $value );
	}

	public function add_idoxxy_bulk_actions( $bulk_actions ) {
		$api_client = new Idoxxy_API_Client();
		$groups = $api_client->get_groups();
		if ( ! empty( $groups ) ) {
			$bulk_actions['idoxxy_bulk_header'] = esc_html__( '--- Idoxxy ---', 'wp-idoxxy' );
			foreach ( $groups as $group ) {
				/* translators: %s: Group name */
				$bulk_actions[ 'idoxxy_add_to_group_' . $group['id'] ] = sprintf( esc_html__( 'Add to group: %s', 'wp-idoxxy' ), esc_html( $group['groupName'] ) );
			}
		}
		return $bulk_actions;
	}

	public function handle_idoxxy_bulk_actions( $redirect_to, $action_name, $user_ids ) {
		if ( strpos( $action_name, 'idoxxy_add_to_group_' ) === 0 ) {
			$group_id = str_replace( 'idoxxy_add_to_group_', '', $action_name );
			$api_client = new Idoxxy_API_Client();
			foreach ( $user_ids as $user_id ) {
				$user = get_user_by( 'id', $user_id );
				$customer = $api_client->get_customer_by_email( $user->user_email );
				if ( ! $customer ) {
					$customer = $api_client->create_customer( $user->user_email, $user->first_name, $user->last_name );
				}
				if ( ! empty( $customer['id'] ) ) {
					$api_client->add_customer_to_group( $group_id, $customer['id'] );
				}
				delete_transient( 'idoxxy_user_groups_' . $user_id );
			}
			$redirect_to = add_query_arg( 'idoxxy_bulk_action', count( $user_ids ), $redirect_to );
		}
		return $redirect_to;
	}
}
