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
define( 'DB_NAME', 'abc' );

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
define( 'AUTH_KEY',         '+5!&!AS;*%Tk3y38%M? y#7V3Z55}l%IBJ!R*p.LJza^VZZ!%WlFj7h|T(EKy.jY' );
define( 'SECURE_AUTH_KEY',  'Yl}v3E@:9[%Lsv.UB$Zy5^fZ1!TB^)Sz[{llr)&^Xf$v4>FIj~B?<xQ}<U-.SHoS' );
define( 'LOGGED_IN_KEY',    'tf8M:JaQ6am4:,Pstbc#FxRSi%L8I#9ZQD?.#VPRJRXA27J.K]~_Ud},R5k{-8]$' );
define( 'NONCE_KEY',        'ZOkJ[+J;2FG>?x.&{d@Ty.=5S)J@ikst:q9PoL4dFgN6BR7+5n$d>8Q~jsZ|(B_U' );
define( 'AUTH_SALT',        'G+ju[U*(, +EQq@m%j:P](-:VF&!TZ]qyZy$T<%V+]Cv2/d^c`j|4|qEAg5{>e<J' );
define( 'SECURE_AUTH_SALT', 'V5MY_Zw;K;Dk0^|Lu |0exDs)t?t--okd cb%L$R>?HYkc4buxR4Tx}P^#v@4|j!' );
define( 'LOGGED_IN_SALT',   'V{7RmuCw>[=OU}39_:BD17q6e|<}Ip/7o1{M#C<A+wN+56^J7RmGpy_<=?oB-#Qh' );
define( 'NONCE_SALT',       '-[aU=jNf|KzY96b2X+*]q_z[|cs-4.m4>g4D4LDR6,/,}J#ekTWZSEOR=9<1{ZyS' );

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
