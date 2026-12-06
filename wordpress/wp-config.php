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
define( 'DB_NAME', getenv('WORDPRESS_DB_NAME') ?: 'theherd_db' );

/** Database username */
define( 'DB_USER', getenv('WORDPRESS_DB_USER') ?: 'avnadmin' );

/** Database password */
define( 'DB_PASSWORD', getenv('WORDPRESS_DB_PASSWORD') ?: '' );

/** Database hostname */
define( 'DB_HOST', getenv('WORDPRESS_DB_HOST') ?: 'mysql-2eee6bb8-anadonwordpress-a4.e.aivencloud.com:24160' );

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
define( 'AUTH_KEY',         'kG{z|P]B<l?_`Wg]IR8R>/Gq?.t3E#ekwicdJD#0H<T1dGFI&yz2|Mh6|xV;7^aM' );
define( 'SECURE_AUTH_KEY',  '. 8#pr^Pz[zOA@Z}fQl1NQE3W-kz|09UQ6g$wRxBvTZp<wW?E@)6:yR)|24l2cYG' );
define( 'LOGGED_IN_KEY',    '=*vYj_Q`r?2bq1hPc;gTXgIvLW0e Ed:G[lFGpFT:R +K;FM<Pw+d,4Nf[by|?.7' );
define( 'NONCE_KEY',        'c2}GOqf0?VwX$wB,)RX^Tc?*I1qHjWPmq#WV@72GN|4MmvA%<H/t90+<{+.zj`UL' );
define( 'AUTH_SALT',        'st~Q*R&fEo^rL6~$OXAnl-v^S13nPI<9V}v2/FrZa=k!]Knd?i+3SW=t!gCnfmvk' );
define( 'SECURE_AUTH_SALT', 'p?BIR9aX8pN)c-s5-1(%aG2U?<XN+T=oNt$Jg:%UUJx.RLQ+_TEUuVMkPurMKTh~' );
define( 'LOGGED_IN_SALT',   'DHcL5Yq/m}_|Wr{$g%o/[*klRH^e[]2y<H8@nHFN[]<)r;nz)^5~l@Y#1XPdW(!<' );
define( 'NONCE_SALT',       'xA5qW1r[6~gG9<0LxvduQ5cVg(CwL^,3BUOHTS=#@4)9P:dT+hW$psUl=*f::&0R' );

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
