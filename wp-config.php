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
define( 'DB_NAME', 'test-wordpress' );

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
define( 'AUTH_KEY',         'jNx,gh~2%j:-j7<]|1O*qab9&:Ym {]Sm&M]Q:KiZ5&vxT=yNz_le|,sQ=QQ0FT<' );
define( 'SECURE_AUTH_KEY',  'zWeEhi?^FU~T{h%WT!@x|V$g=%~rh*PT{9&0t}G}04Zg t(bW4~%Y*1*Z6iKJy,h' );
define( 'LOGGED_IN_KEY',    'd*x]>37[o0.gQ]pyH)N k]`Fx,p`R/@n4$2mXAZhiFB[^&zs7.!N[ZS8MxMG=su7' );
define( 'NONCE_KEY',        'vzgZq1}#6_K4)@^3&>ytds7@fz3 ~mYbgGq{QQuH[]~IP8D{.yDnq3P> sb|_ib$' );
define( 'AUTH_SALT',        'i|OH#!/Is;]$3i.qI;^TTfz$fZl%LK](_V4COx:7HVq%3bH-du-}4iq%J Ns:?cF' );
define( 'SECURE_AUTH_SALT', ' RJI!/(~ @baz?9N$Ph Vo6y. SYnm6Z5/ja%!Y A(DD$G<dqW)u,*v7<NX<tuz%' );
define( 'LOGGED_IN_SALT',   '*[Vz!Ve_A`G3xi8o](MHomx)FWQ]:/bJeZ?B11*|k$i4xi?dE>3hKN1(Hk8cf1G~' );
define( 'NONCE_SALT',       'MzyVQKO>@>FE%[Q/p2,`$M{zAelm]~SN  F_0q8m2saE>6XL*^1m|Wa9Sqdl}2%>' );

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
