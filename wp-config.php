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
define( 'DB_NAME', 'text01' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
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
define( 'AUTH_KEY',         '<_D}zIXTOTVE!rj[A1V4[l1<TLCZ[aUjWloDJS%d(NY[8>{l;Wv,nw<o%*,i@fY#' );
define( 'SECURE_AUTH_KEY',  'r5r:o#-Q`cC12ufu=Z2gtcSVh,/95~rX;|xA1;#dP60sx@3m EAs4J sC -^dPDG' );
define( 'LOGGED_IN_KEY',    'r&[, 1efX3[&O_QOXn&J}ML8S?4+)=QLDYFJQ9U]b}L.TfA}qrp#hq+Fi>vd{c^b' );
define( 'NONCE_KEY',        'QcbWEBp^UjOWD,Jq,iKZ]{qeU2!..=)]E~p;jml^;%y%GcMUyy|EQDeSH8qrRUkW' );
define( 'AUTH_SALT',        '%sS~qCw4uxC^*=i L,cti2}>C1 q8y{^[U{mdw)A8l04~,%8P*+%9R.N@X2eK!6D' );
define( 'SECURE_AUTH_SALT', 'E1N?jGPOARC5v#P8!@cbM+5uUp!^;ycu=sOS@SAc;-J?zInf]esEi4:BXs%M|.ZR' );
define( 'LOGGED_IN_SALT',   '*tg[UZNVWUYK@9+bqKk<SOCx89OpgBm;+D$z^}Yq2nlYmw:goyxJ;VzIh|<+qVJy' );
define( 'NONCE_SALT',       '$RAWYtV]|p^J.3,n&z;eu>}gJHA:gfZ36t:P3^{z``Fk9g#e p#.m]FGvRwP0j<A' );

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
