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
define('AUTH_KEY',         'N/e{`7kDe&qIHLT!VbB<AU)U]oOl>sh)A;~{U%-=b7W7S%V53nc1:yGhDj!w LfP');
define('SECURE_AUTH_KEY',  '7=5S9`Rg8rUQVe! e$o,W-N&zI+6jBOc,B)vctJ=@p}MxRrdjHH#:{m1k,pB-SgB');
define('LOGGED_IN_KEY',    'c>gS2i$ZOLuaO{1j@e.ZUcB4LeB;8Q[^>~Bqg+1}iig `72uZ1gbvII#2*+Uv-ZO');
define('NONCE_KEY',        '|yOp()x [w.8EUzn`}zx3pk1_k`U5[jZf4//eJ1Nn/HP;NrA5jI*I(OqV%t?dy}W');
define('AUTH_SALT',        '7cW%}tcxPA{ox!M)kZ{N@iueUUbL0V,F}CS=eFg5%h+,Q%>t6xmED1&6.Qwe$O0(');
define('SECURE_AUTH_SALT', '].p>li^-&X~)q*J%5$;+HV2*6ya1&7/`&%94zHg?JTVPtQ$J)b[rE-%p.gay{|0c');
define('LOGGED_IN_SALT',   'vbZAWp2z*>}Lgd:DsF.e3T!OB#(do7!P@TkFRr!&F+=n6~AC*I$e-#C*k$.|gIq{');
define('NONCE_SALT',       'sePjPp!2gFN*W5]||k3Ucq$I7)JJ-j9R aBs`v6RgIV-M-2({gH#|AOZV0}~=w[Q');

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
// Render HTTPS Proxy Configuration
$_SERVER['HTTPS'] = 'on';
define( 'COOKIE_DOMAIN', false );




/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
