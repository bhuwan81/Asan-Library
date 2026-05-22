<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * [asan_library_books] — public list of books with availability.
 */
add_shortcode( 'asan_library_books', function () {
    $books = asan_lib_get_books();
    ob_start(); ?>
    <div class="asan-lib-front">
        <table class="asan-lib-table">
            <thead><tr><th>Title</th><th>Author</th><th>Available</th></tr></thead>
            <tbody>
            <?php foreach ( $books as $b ): ?>
                <tr>
                    <td><?php echo esc_html( $b->title ); ?></td>
                    <td><?php echo esc_html( $b->author ); ?></td>
                    <td><?php echo asan_lib_book_available_count( $b->id ); ?> / <?php echo (int) $b->total_copies; ?></td>
                </tr>
            <?php endforeach; if ( ! $books ) echo '<tr><td colspan="3">No books yet.</td></tr>'; ?>
            </tbody>
        </table>
    </div>
    <?php
    return ob_get_clean();
} );

/**
 * [asan_library_borrows] — public list of currently borrowed books.
 */
add_shortcode( 'asan_library_borrows', function () {
    $rows = asan_lib_get_borrows( true );
    ob_start(); ?>
    <div class="asan-lib-front">
        <table class="asan-lib-table">
            <thead><tr><th>Student</th><th>Book</th><th>Due</th></tr></thead>
            <tbody>
            <?php foreach ( $rows as $r ): ?>
                <tr>
                    <td><?php echo esc_html( $r->student_name ); ?></td>
                    <td><?php echo esc_html( $r->book_title ); ?></td>
                    <td><?php echo esc_html( $r->due_at ); ?></td>
                </tr>
            <?php endforeach; if ( ! $rows ) echo '<tr><td colspan="3">No active borrows.</td></tr>'; ?>
            </tbody>
        </table>
    </div>
    <?php
    return ob_get_clean();
} );
