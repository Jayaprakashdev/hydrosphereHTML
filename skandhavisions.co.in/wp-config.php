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
define( 'DB_NAME', 'hydrosph_skandha' );

/** Database username */
define( 'DB_USER', 'hydrosph_skandha' );

/** Database password */
define( 'DB_PASSWORD', 'skandha@123vi@' );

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
define( 'AUTH_KEY',         'BdV>&;r,|;;[DB%fnU4R&dH8n8S]S<j`*+pXi/Yh1w225g>ksI/x:ti)bh@@:RM]' );
define( 'SECURE_AUTH_KEY',  'I7R&#p[`eWz[H2qo!E+nGII+Z(hi`9.xDRN7s#L>cdvi!BGOoWxD`TF5JBxYLiBl' );
define( 'LOGGED_IN_KEY',    '^4So(6o70]l:*iM2FH7q_Nx`L%!krF$ ^*Mg:{xch Jme62:{AykQ}h3Ji*#-2SY' );
define( 'NONCE_KEY',        'R=.J#cIk32ki00g1e}J*03gFn3KM)Nx<Kcu]O{|uvAu&F{FL@Eg>cgo|I)m;/!9^' );
define( 'AUTH_SALT',        'nYK:yJXkUq}#&E<x28,5aDPgIU1rx8HvgDDJus(xgDRG5vS[G ^w;~*/`W@en.PV' );
define( 'SECURE_AUTH_SALT', 's:Sf-]#-(vVsuWv+,tqdWwG,&[/$b}nIj>:s@$AUW{2PKz?1G?yHUh=>XuYyAy+E' );
define( 'LOGGED_IN_SALT',   '`9R7U#akhBfF,=0/l<LL_qcOj$2JZ`Rk&3QvF4*NvYV V!53Ga6{h{8Ss%13FVL6' );
define( 'NONCE_SALT',       '@? * 7`/KhKo;Q)dHk]|`.2#sF{g1R`<A1RYKza6wX:=S,Ufb?VHk+v9kLu)m-$?' );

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

define('FS_METHOD', 'direct');

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
