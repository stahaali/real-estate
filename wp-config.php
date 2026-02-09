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
define( 'DB_NAME', 'realestate' );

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
define( 'AUTH_KEY',         'vMN<TyhFj+B@/#P;LcK+8^h_;4=r#`Hr3Z/fk`q}](acg)&-[Xv(0x.yUgP~w9vu' );
define( 'SECURE_AUTH_KEY',  '@#tR5HuRV?_vT2PScrxC<(|P>FjenwjIDj2U+Y3i7@A8NV=Zo;ZUmZy+1x;n!W%Y' );
define( 'LOGGED_IN_KEY',    'Q5M3:u0YAp)p MR*Qds,m?X,9jU18(X:3PU%wOd_Zo8-0/:e@GMh.|&dKRZtLuBW' );
define( 'NONCE_KEY',        'wx0egK#(ovYuaB3JpIta+l9m24xsH37cTa/36>`/!IGPYf~Mv 4h|[eV9_XB5zp]' );
define( 'AUTH_SALT',        'yiKx1/eP.5j&29P?8HqzY([k~!_}F*&rg `x!m/6VsO~4B44%[q#cg `OX(lDmci' );
define( 'SECURE_AUTH_SALT', 'Gj U;w@qYyA9ma)?YM<9,l<pbv|=q&C~jek;f4[Q5`%M3|7Zc8A,uGp9*eyc:/Va' );
define( 'LOGGED_IN_SALT',   '/VlA&J]`)y_CU%;2c$!Dsrq9Go<WJh3r%(M@3mJlk,XW;F<fY=3hK,rDKjLDDE<n' );
define( 'NONCE_SALT',       'm3lXaB2Yf06U|;}g7n<|TCQ%6jRA-FuXoBU-}=02]!&7(C Mi;H7t4MN2_zzmWw4' );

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
