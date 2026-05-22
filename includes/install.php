<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function asan_lib_install() {
    global $wpdb;
    $charset = $wpdb->get_charset_collate();

    $students = $wpdb->prefix . 'asan_students';
    $books    = $wpdb->prefix . 'asan_books';
    $borrows  = $wpdb->prefix . 'asan_borrows';

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    dbDelta( "CREATE TABLE $students (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        student_code VARCHAR(64) NOT NULL,
        name VARCHAR(191) NOT NULL,
        email VARCHAR(191) DEFAULT '',
        phone VARCHAR(64) DEFAULT '',
        class VARCHAR(64) DEFAULT '',
        created_at DATETIME NOT NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY student_code (student_code)
    ) $charset;" );

    dbDelta( "CREATE TABLE $books (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        title VARCHAR(191) NOT NULL,
        author VARCHAR(191) DEFAULT '',
        isbn VARCHAR(64) DEFAULT '',
        total_copies INT NOT NULL DEFAULT 1,
        created_at DATETIME NOT NULL,
        PRIMARY KEY  (id),
        KEY isbn (isbn)
    ) $charset;" );

    dbDelta( "CREATE TABLE $borrows (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        student_id BIGINT UNSIGNED NOT NULL,
        book_id BIGINT UNSIGNED NOT NULL,
        borrowed_at DATETIME NOT NULL,
        due_at DATETIME NOT NULL,
        returned_at DATETIME DEFAULT NULL,
        notes TEXT,
        PRIMARY KEY  (id),
        KEY student_id (student_id),
        KEY book_id (book_id),
        KEY returned_at (returned_at)
    ) $charset;" );
}
