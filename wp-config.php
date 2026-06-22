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
define( 'DB_NAME', 'apros_db' );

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
define( 'AUTH_KEY',         'v9N.3#J1w40.cS+/e/0>!mb|2A{;PhI9N/on<pMggRkCyS^YGmcDqVQf0faR>1!T' );
define( 'SECURE_AUTH_KEY',  'DBY9%l<yQ-,3mLYN|M6B<< ,80/.r{{1s)WzV(0u.;xU(5S3oI;Tgi4!B#1ZZio@' );
define( 'LOGGED_IN_KEY',    'x2])[?hJ6.mwm)z#;+Nqt@d*dN}{~~Vey@]X@DP=xY`-Q* a0<?F<%sEi_@oOss(' );
define( 'NONCE_KEY',        '!p(`RcDA-1QhnxouVu>i8,gF$,MA+bJxNzb5W(0;=v)JCl$_??8nk;!!*gRQfWb*' );
define( 'AUTH_SALT',        'LL~x5YN5s_~EGl?$1d3P+ef[828**1Cx5|N0h~-s#CNhg?D![JAZu-nIUx0$N;6.' );
define( 'SECURE_AUTH_SALT', '2~L`>Dmz5b`$|yU5l2f=!iXr)UC[v15)70*z4IK,sA=]e|W!LNw!F3<GFRwJ<~J+' );
define( 'LOGGED_IN_SALT',   '-fv$cM4&ppBnJo/0|Hy,e4gG{Uo,./eI10Q-?Z9<tOOfezyy:C&W/O8~y5I1m8;.' );
define( 'NONCE_SALT',       ';M4T8;`^o!(_U<jmC$*VI6IE/wd,mJB;UED%uQ^~?sEbO#7[[*zQz^: Ft(=o)7g' );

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
