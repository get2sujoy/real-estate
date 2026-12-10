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
define( 'DB_NAME', 'wordpress1' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         'yyjz3UgU7f/NXUp93O6xLaAEhZXuty4poXtgHJFopAorm+uvHJR9PGb9eztIKNpT' );
define( 'SECURE_AUTH_KEY',  '/kbG0TPGkxCcb5ZCJk1I2YjnBgS7aIwBQ55ndBmuY+EefljsS34pUuYWMrldBtYq' );
define( 'LOGGED_IN_KEY',    'KxxgayML7jI2QkPRFuPBy+GqURzCoBHqG+ZrVYB2SRr0LTBOCJhVQVEUlQXHq+7s' );
define( 'NONCE_KEY',        'h/GB+W/lM5Y6AOoVzFMx4C2xIUblrrg3hlLFAVy5n9P4NNVfoXt2FFddOKz+/ocD' );
define( 'AUTH_SALT',        'TmQJ+THO+vpjmHYLsGBNFJ3xUr5SiTt7MLrM6MJnxzr8D5JdB7HSx++/1+Cf9lbC' );
define( 'SECURE_AUTH_SALT', 'dX9/5A2ptAeDrVzns0rigT9oVM+CFOjCtE+g4EctLKvMoKbnHbl5eulZiaf8pbzY' );
define( 'LOGGED_IN_SALT',   '7b3389w4GJcTN0bjz4D9RIivR0ASprqjrWaNvtQUxcI2ZCXcThlU3ugUs32/fFHO' );
define( 'NONCE_SALT',       'PfMdSUFr4uiVJLYFpWnySpeX6+1IeMvVDOOdrPxIXYP6KxD2RCwn84UaC2/LKail' );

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
$table_prefix = 'real_';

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
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'DISALLOW_FILE_EDIT', true );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
