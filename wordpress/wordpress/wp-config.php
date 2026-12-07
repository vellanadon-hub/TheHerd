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
define( 'DB_NAME', getenv('WORDPRESS_DB_NAME') );

/** Database username */
define( 'DB_USER', getenv('WORDPRESS_DB_USER') );

/** Database password */
define( 'DB_PASSWORD', getenv('WORDPRESS_DB_PASSWORD') );

/** Database hostname */
define( 'DB_HOST', getenv('WORDPRESS_DB_HOST') );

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
define('AUTH_KEY',         'sYYKY9P(V:bqGsLAu`?:Q3#]}y*MGU9nsW-kjU1oBvq]@9cpLFn<%-^LKFJ=4*kc');
define('SECURE_AUTH_KEY',  'j`Z&~tLVA+e%oct(SVoDB!Uz>]%.:,I|g7W`GRBNuv,=y+?%fp/.|9MiWXnoJob~');
define('LOGGED_IN_KEY',    ';vm:[AhJz$YY;s,xG<D[&%f1}s/!|5h{Q5@XlQuIPY#}`J1i6w3=4>hJ7~Y8l=6h');
define('NONCE_KEY',        'JoqY=_4[bI/f%[hD#eU ym+FHMbMDLVqo@>z@X_ys}|>$I,m?}P`bK9ANjCVJV^K');
define('AUTH_SALT',        'Lb_=gF?KIng1@+CrB|D&&*!6&V8K>,1&Mpaw>+./70q0Uxw.EuD-NIV!1+Kz$*||');
define('SECURE_AUTH_SALT', 'gs@it@$5#>DzsP-;l,Y5YvUVgc/vH&8dL0Tb1EJJjja@e|W^ts>$wl<lHFR AfEZ');
define('LOGGED_IN_SALT',   '4~~t*2on1l576oK]LBj-1~fWF7b+<~lAdNzf1N#:>;6F(H?In?o[cZzgYgF,T;q]');
define('NONCE_SALT',       'ri4ghgzEv+QDg`:@PF^2d?lW#wbn^/L.owaTQ$}8[<!lX9IK5ebUe`=C--?a)B+Y');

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

// Aiven MySQL SSL Configuration
define( 'MYSQL_SSL_CA', __DIR__ . '/ca.pem' );
define( 'MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL );

define( 'WP_HOME', 'https://theherd.onrender.com' );
define( 'WP_SITEURL', 'https://theherd.onrender.com' );
define( 'FORCE_SSL_ADMIN', false );

// Render HTTPS Proxy Configuration
if (
    !empty($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
    strpos($_SERVER['HTTP_X_FORWARDED_PROTO'], 'https') !== false
) {
    $_SERVER['HTTPS'] = 'on';
}




/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
