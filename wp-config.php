<?php
define( 'WP_CACHE', true );

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'kameel72_blpq1' );

/** Database username */
define( 'DB_USER', 'kameel72_blpq1' );

/** Database password */
define( 'DB_PASSWORD', 'S(BwJcx(W[]huiiyfN.84&#5' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'AcZyYp8xiu5gqQKRgugteagrJfcxjerroDwn1o8qSvZ0yWjdjh2ZLOGgNdWSlQYC');
define('SECURE_AUTH_KEY',  'RAf2Mzi4HnCyoQZqzxhiD9mJZOo0DpX6g0VIABy8OjY4kAMtimHxhCxzyutZGWIl');
define('LOGGED_IN_KEY',    '1saAmjvZGc6WzpAKP5NlVsjnzx8Y1Ihw3e1RBRJsMKmd3bgz01GRaKPO9L8QuNu7');
define('NONCE_KEY',        'nNNysbH5wsQgAIixNEMMXwCP7iuvfdnKoggFG6mPMLIIObRRCj6DZzA5TH3wfFFk');
define('AUTH_SALT',        'wAgGLLl1cSPJ2foVCXsdpZuNhY5FlT3VG0g6jFZUP9AShyoe4bWgugXd3ydIKAqE');
define('SECURE_AUTH_SALT', 'oOBtZLiRd58MqOoasOQoFFlJk0Wsnkb7wz2yEWWikxCaHCm9vNmNT056jNCU5Nfq');
define('LOGGED_IN_SALT',   's6g4Sx1F1ZzeZg8fhDAP4wjQ5y3nX5rHfgfHzdBCE1a8fdY5soYEiWpprHLbf8ZA');
define('NONCE_SALT',       'ovI2vw1yxvcgGzT1oLvKcSCiiXG116Xpw2CFp7vCMIXIw9YDbvqANxv0sg6ywIpD');

/**
 * Other customizations.
 */
define('WP_TEMP_DIR',dirname(__FILE__).'/wp-content/uploads');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'j5kp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
