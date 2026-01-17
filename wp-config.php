<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'hijazile_olivia' );

/** MySQL database username */
define( 'DB_USER', 'hijazile_olivia' );

/** MySQL database password */
define( 'DB_PASSWORD', '2lpe7%C*B^f~' );

/** MySQL hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',         'O:];&*7Ojobeiu(t`1n;gy:3/(G%zPdNPMHFV%q~L(RJDNF1Z!-v*tU,MLIrib|{' );
define( 'SECURE_AUTH_KEY',  ':v55:{JZE-nX_#hy.s?TC4M;M>QV?2=$MDu*`CS8:+t_^&>3f[m.-anU:r`^Bo+1' );
define( 'LOGGED_IN_KEY',    'I;phWY<5P}9Y!sxytPd5+7l6XG$gDGUv+Xw9qs*tGm<DmV6 J%Lu~Tr3h(80+t8Z' );
define( 'NONCE_KEY',        'saYuFR-?(5AGAQJ`KDn2cg^cGv8rY4V><y;4]C{j+~pmNjN+Z,(?E<s#sDPGIz&k' );
define( 'AUTH_SALT',        ';6+MVx8^k*y?{Ab~i;)cQ1<YkprZ#a9haTC:ja]pO%K1~,ICNJsJ|BN-w:`gU|p%' );
define( 'SECURE_AUTH_SALT', '9X-GB*Ij_q LG4r!zfH!X6s9T7kHXHqVi#HCVB*_zf4hgCU%Tvh2Y%G!C)3al<+Z' );
define( 'LOGGED_IN_SALT',   'FRARN.45@o<s5s4Y]m2~~Cu}|HW3E<fx77PAn!1fhT~pTvku;Hf=BYg4Azj1]{>Y' );
define( 'NONCE_SALT',       '0udI5C$q+zRL1^,]NS&!l9N|hPF;x8@@+n}ez;R4QWh).P5q79z#jYx>YW [%*{C' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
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
