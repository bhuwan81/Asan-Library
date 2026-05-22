<?php
/**
 * Plugin Name: Asan Library
 * Description: Manage library books, students, and borrow records. Designed to pair with the Asan theme.
 * Version: 1.0.0
 * Author: Asan
 * License: GPL-2.0+
 * Text Domain: asan-library
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'ASAN_LIB_VERSION', '1.0.0' );
define( 'ASAN_LIB_DIR', plugin_dir_path( __FILE__ ) );
define( 'ASAN_LIB_URL', plugin_dir_url( __FILE__ ) );

require_once ASAN_LIB_DIR . 'includes/install.php';
require_once ASAN_LIB_DIR . 'includes/db.php';
require_once ASAN_LIB_DIR . 'includes/admin.php';
require_once ASAN_LIB_DIR . 'includes/shortcodes.php';

register_activation_hook( __FILE__, 'asan_lib_install' );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( strpos( (string) $hook, 'asan-library' ) === false ) {
        return;
    }
    wp_enqueue_style(
        'asan-library-admin',
        ASAN_LIB_URL . 'assets/admin.css',
        array(),
        ASAN_LIB_VERSION
    );
} );

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'asan-library-front',
        ASAN_LIB_URL . 'assets/front.css',
        array(),
        ASAN_LIB_VERSION
    );
} );
