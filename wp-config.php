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
define( 'DB_NAME', 'gyanxp_db' );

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
define( 'AUTH_KEY',         'Rd@_#EtwliS6IeB.XAG E@c7t%L,=v<*(4UgK|2{vJ$.[^Hcufjg_ex.t.7MMO*<' );
define( 'SECURE_AUTH_KEY',  'm1NA0[0ZG.@cj#(,6Fp}>YK0-@]rB<xFC<f@F5[`+e9o>t.4}>e+T{s`aBEKlH9I' );
define( 'LOGGED_IN_KEY',    '#2v(!OdxDw) F&42f`.JQS8~$R4Uy=iVm>^Z;UJ:{2{rf9:?47u5%dNNTye=T*av' );
define( 'NONCE_KEY',        'buD]qCHCe{ ^0,|$H(g8-Apqy-u3M~!x/.+^$4M|I_6YCu>H VkF}9vjmv}pVlQ:' );
define( 'AUTH_SALT',        'w.:zYA%+3_imAvFDB*yt>|,^EwW$MQ,Zj~w>^`Ep-?@pm9nytKrK^u-_9%Bt 1ix' );
define( 'SECURE_AUTH_SALT', 'GzhPb#1:-ac|q%NM~@n$ >y_hRjo$p7eH*xv,K6XURn,+CkEQiB(or`jD_vx%}!=' );
define( 'LOGGED_IN_SALT',   '?V,b:KN+*JFkcBM(]ODlFj82e+S{bxS?{49|Vv[S0QNS>#R`u!Z#y&^Ye25/B~fP' );
define( 'NONCE_SALT',       '&ji2,dja li6wFWltB?9^IPNtN2(zL8IZfXGMT}sfN~fLi7^uVsGDq+@8i6a8YZR' );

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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
define('FS_METHOD', 'direct');


/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
