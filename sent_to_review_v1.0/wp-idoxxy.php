<?php
/**
 * Plugin Name: WP Idoxxy
 * Plugin URI: https://github.com/kamiltonkowicz/wp-idoxxy
 * Description: Integrates WordPress and WooCommerce with the Idoxxy durable medium service.
 * Version: 1.0.0
 * Author: Kamil Tonkowicz
 * Author URI: https://github.com/kamiltonkowicz
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: wp-idoxxy
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define constants.

define( 'WP_IDOXXY_VERSION', '1.0.0' );

/**
 * The main plugin class.
 */
final class WP_Idoxxy {

	/**
	 * The single instance of the class.
	 *
	 * @var WP_Idoxxy
	 */
	private static $_instance = null;

	/**
	 * Main WP_Idoxxy Instance.
	 *
	 * Ensures only one instance of WP_Idoxxy is loaded or can be loaded.
	 *
	 * @static
	 * @return WP_Idoxxy - Main instance.
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->includes();
		$this->init_hooks();
	}

	/**
	 * Include required files.
	 */
	private function includes() {
		include_once dirname( __FILE__ ) . '/includes/class-idoxxy-logger.php';
		include_once dirname( __FILE__ ) . '/includes/class-idoxxy-api-client.php';
		include_once dirname( __FILE__ ) . '/includes/class-idoxxy-integration.php';

		new Idoxxy_Integration();

		if ( is_admin() ) {
			include_once dirname( __FILE__ ) . '/admin/class-idoxxy-admin.php';
			new Idoxxy_Admin();
		}
	}

	/**
	 * Initialize hooks.
	 */
	private function init_hooks() {
		add_action( 'plugins_loaded', array( $this, 'on_plugins_loaded' ) );
	}

	/**
	 * On plugins loaded.
	 */
	public function on_plugins_loaded() {
		load_plugin_textdomain( 'wp-idoxxy', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
	}
}

/**
 * Main instance of WP_Idoxxy.
 *
 * Returns the main instance of WP_Idoxxy to prevent the need to use globals.
 *
 * @return WP_Idoxxy
 */
function wp_idoxxy() {
	return WP_Idoxxy::instance();
}

// Global for backwards compatibility.
$GLOBALS['wp_idoxxy'] = wp_idoxxy();
