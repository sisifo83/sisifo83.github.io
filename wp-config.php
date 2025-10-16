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
define( 'DB_NAME', 'cardio_jaen' );

/** Database username */
define( 'DB_USER', 'cardio_jaen' );

/** Database password */
define( 'DB_PASSWORD', '1234' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3307' );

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
define( 'AUTH_KEY',         '$.M7hTr7=3F$;?+{B}g;#$g$STS{:[WCnHQZ1mPHP^A>OX9*dQ^Lgn}CvagUbeC*' );
define( 'SECURE_AUTH_KEY',  'bP)^!OHGNHx{4QDu9NZ5XZ}}`JhnP&7^7|qGAPfGf .Ne|7C:Dn/moH<fp#d1iKv' );
define( 'LOGGED_IN_KEY',    'gHq3ujjxbC&h5FmuLh<DbR<9w<r5Md[>Pmqx<=vDnl2_7Qu)V.TaDqbHfs!$6kXt' );
define( 'NONCE_KEY',        '>kE~q&CY+ln)Z/%M:hb2R5[dC-dr+Wr4]`<nsI>(#=e!#;,2nI)?&f`RK_E/M}lj' );
define( 'AUTH_SALT',        '1I|3*^=rN6}>h%*Sl-ZGzN;}#H~e7EQ|WU6=MHKdDNdi8{>:4?1cwq_0<Z]vOj0V' );
define( 'SECURE_AUTH_SALT', 'krW=vb&(ZDvL[.MPbE<tWV1HB0!~D)}k!y}$9I|km<iO9%.YY,w#KJlakkp+tJzd' );
define( 'LOGGED_IN_SALT',   'h//)/Ek=W(Yf/-C9n`joB*Ar:3A^3+3QlO`);,=xs-5g6]M(Exw=Q3do;KlDlu=G' );
define( 'NONCE_SALT',       '(|l9&&PTW1:#%+H~/ KY +TsdWnMy4J~/^DF`V#gUzox.MZ=43lfVn$tWaAz,7Nd' );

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
