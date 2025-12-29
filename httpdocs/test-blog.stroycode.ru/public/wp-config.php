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
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u1835287_testblog' );

/** Database username */
define( 'DB_USER', 'u1835_testblog' );

/** Database password */
define( 'DB_PASSWORD', '*r85N06sg' );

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
define( 'AUTH_KEY',         '(9d)x,)O AOMCvJ(f7(c[5PME(K *)`Tx}`b^@}Vg[Da*ZKTUP]*o`!@>b5CYfuJ' );
define( 'SECURE_AUTH_KEY',  '8 d2SYRHojbzhZX;HG7qln:SPAg[e7Yi^pZ0-o?lXw`-n%V`bsm{nk7D^Y|u{[]-' );
define( 'LOGGED_IN_KEY',    '=)OJSC*+sv.*I_W#SxnkXtx.A6iAL(/-Z7=ag%U$V.YzI;h&){SVE$[<r<gs;3dw' );
define( 'NONCE_KEY',        '*Hay57r-UJvkJaNSVg!loD-xc9NB;2~pf6*z (ef{vNuw[+fu[vo}#F -wGPo=^E' );
define( 'AUTH_SALT',        'MKA39$x?9nNUHS9AwO~e l^(-,?D2iFyFMjyx&h mp#Z[X-f[Vx&6##lqBE,{?ft' );
define( 'SECURE_AUTH_SALT', 'L-3lAU#Q3a@m~Y0nV,vR=fJYWS7A0WRY$~RB$v>0=ABUu~*S|3%Jao%I6&|LHM0h' );
define( 'LOGGED_IN_SALT',   '[=:0NSP7a>Z*^ 4uBG<7>s-6@G(:BKYcdj_n-J:&rc=glBAuwMA2-oxct%go_LFj' );
define( 'NONCE_SALT',       'p]1WE%nb3b8YX/Jyu|qB#dmCZ>ohjog|z@zOMbc+B,]{V C<pT/.DHIhWDO{><CJ' );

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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */

define('WP_POST_REVISIONS', 3);
define('AUTOSAVE_INTERVAL', 180);

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
