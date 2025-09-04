<?php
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
define( 'DB_NAME', 'infinity' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

if ( !defined('WP_CLI') ) {
    define( 'WP_SITEURL', $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] );
    define( 'WP_HOME',    $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] );
}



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
define( 'AUTH_KEY',         'NKVezY6ndkJyXo306Kv31QVKHvsxTBzmpO8zsUxNMynuXGlYl0zVmWWP1cDyc66r' );
define( 'SECURE_AUTH_KEY',  '8hnjqPshqC8uNdryfiCYz0HD0elGE1lQAj6Xnugkcdz7jl3XVcjmPH6KkIr35iKm' );
define( 'LOGGED_IN_KEY',    'ic4h4bAR5E8vrX0OzOFT54mE8EjsES9VTVygYqc7HwP0VEnbNbyCUfOehUYQt2Qf' );
define( 'NONCE_KEY',        'kOmZ6VmBv3x91NVA7IukZsGepwaVQVg6zBcwZBmpbpZTSUdUWLdYmlNiem2u0RoC' );
define( 'AUTH_SALT',        'pf2KwkXyZ7lnlSWX63S95JAFRxMYtc4YEL4ioIIPGEGdeVWL1cwOIOsJrfHVupkB' );
define( 'SECURE_AUTH_SALT', 'Kko69TjbUoimPHOlFBGTj1cXEDEEK6bF2OxbXmCdbKx8W4FAAr1rmbDZCBkGkLlD' );
define( 'LOGGED_IN_SALT',   'YmPWNParXJvvnRwStV8IqGdhBXc59SXYXRT2H8LnBl023qJdlWNs6RIQcOhN0NQF' );
define( 'NONCE_SALT',       'kID74lnydGh3ZUaU6SM28Sz3eOSNltocxR4V1CF23mRcPQijQQbmtYy8LLH4IJTd' );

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
$table_prefix = 'wp_';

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
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
