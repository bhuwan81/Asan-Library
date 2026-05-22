<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function asan_lib_tbl( $name ) {
    global $wpdb;
    return $wpdb->prefix . 'asan_' . $name;
}

function asan_lib_get_students() {
    global $wpdb;
    return $wpdb->get_results( "SELECT * FROM " . asan_lib_tbl( 'students' ) . " ORDER BY name ASC" );
}

function asan_lib_get_books() {
    global $wpdb;
    return $wpdb->get_results( "SELECT * FROM " . asan_lib_tbl( 'books' ) . " ORDER BY title ASC" );
}

function asan_lib_book_available_count( $book_id ) {
    global $wpdb;
    $book = $wpdb->get_row( $wpdb->prepare( "SELECT total_copies FROM " . asan_lib_tbl( 'books' ) . " WHERE id=%d", $book_id ) );
    if ( ! $book ) return 0;
    $out = (int) $wpdb->get_var( $wpdb->prepare(
        "SELECT COUNT(*) FROM " . asan_lib_tbl( 'borrows' ) . " WHERE book_id=%d AND returned_at IS NULL",
        $book_id
    ) );
    return max( 0, (int) $book->total_copies - $out );
}

function asan_lib_get_borrows( $only_active = false ) {
    global $wpdb;
    $b = asan_lib_tbl( 'borrows' );
    $s = asan_lib_tbl( 'students' );
    $k = asan_lib_tbl( 'books' );
    $where = $only_active ? 'WHERE br.returned_at IS NULL' : '';
    return $wpdb->get_results( "
        SELECT br.*, s.name AS student_name, s.student_code, k.title AS book_title
        FROM $b br
        LEFT JOIN $s s ON s.id = br.student_id
        LEFT JOIN $k k ON k.id = br.book_id
        $where
        ORDER BY br.borrowed_at DESC
    " );
}
