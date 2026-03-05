<?php
define('WP_CACHE', true); // Added by WP Cloudflare Super Page Cache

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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'U|7!r};WxK;4/`07!uUMo(@]1mE2wg-b,Aytw6k|vb.yX)`?IgTI+KhDq7&9&0~`' );
define( 'SECURE_AUTH_KEY',   'dgUTy%zWPb:A5DH496^((DhU0gl46RUhs`32ZE|H%^IgG&=@MK:,o#DVIBM,&Sbd' );
define( 'LOGGED_IN_KEY',     'p(YMAp6Uocx1n-YF{|uqdHNSibktc,L`j{!6FeyM>f:ivR>(aV/yEE|JstOM7<K_' );
define( 'NONCE_KEY',         '6$$`W6]982Tl_p$.=V}f^e6_R,t}NI9Y!0N513mgmfK:>;U2N1J90=5qO9x$tq1H' );
define( 'AUTH_SALT',         '0d8[zM95332Hg5hFjyi]Z*8!i*6^,z^$Nx^+Wau%MM8`}XQpa|j!.1{q1dFe4k#r' );
define( 'SECURE_AUTH_SALT',  'M0`7]oX!crN38rnHaXFd}1gy=WJ%of:?^HC{2ua>>MWRzR0RguV{TABaiC=XuWP]' );
define( 'LOGGED_IN_SALT',    'h-Qed}n<N OeVT7@*}ha[SBs3I|Q_zdLdW4.?xXS1}%8^08+/-lP5gxQ>&__U?i*' );
define( 'NONCE_SALT',        'Jl/6peu(y?:]$mTaqWd}g{0A^MJ~),h)KYy@^>HBONG26sIHJVmtAk%R3.~%b-`a' );
define( 'WP_CACHE_KEY_SALT', 'fVk?MdX+?rUX[?fVn4V!Y=/r&jV5^.y/$JO3<&~ca@Um6JMhCg{.~fp]`ZtDlLwl' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
