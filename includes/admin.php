<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', function () {
    add_menu_page( 'Asan Library', 'Asan Library', 'manage_options', 'asan-library', 'asan_lib_page_dashboard', 'dashicons-book-alt', 26 );
    add_submenu_page( 'asan-library', 'Dashboard', 'Dashboard', 'manage_options', 'asan-library', 'asan_lib_page_dashboard' );
    add_submenu_page( 'asan-library', 'Students', 'Students', 'manage_options', 'asan-library-students', 'asan_lib_page_students' );
    add_submenu_page( 'asan-library', 'Books', 'Books', 'manage_options', 'asan-library-books', 'asan_lib_page_books' );
    add_submenu_page( 'asan-library', 'Borrow / Return', 'Borrow / Return', 'manage_options', 'asan-library-borrows', 'asan_lib_page_borrows' );
} );

function asan_lib_require_cap() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Insufficient permissions' );
    }
}

/* ---------- Dashboard ---------- */
function asan_lib_page_dashboard() {
    asan_lib_require_cap();
    global $wpdb;
    $students = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . asan_lib_tbl( 'students' ) );
    $books    = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . asan_lib_tbl( 'books' ) );
    $active   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . asan_lib_tbl( 'borrows' ) . " WHERE returned_at IS NULL" );
    $overdue  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . asan_lib_tbl( 'borrows' ) . " WHERE returned_at IS NULL AND due_at < NOW()" );
    ?>
    <div class="wrap asan-lib">
        <h1>Asan Library</h1>
        <div class="asan-grid">
            <div class="asan-card"><span>Students</span><strong><?php echo $students; ?></strong></div>
            <div class="asan-card"><span>Books</span><strong><?php echo $books; ?></strong></div>
            <div class="asan-card"><span>Active Borrows</span><strong><?php echo $active; ?></strong></div>
            <div class="asan-card asan-warn"><span>Overdue</span><strong><?php echo $overdue; ?></strong></div>
        </div>
        <p style="margin-top:24px;">Use the menu to manage students, books and borrow records.</p>
    </div>
    <?php
}

/* ---------- Students ---------- */
function asan_lib_page_students() {
    asan_lib_require_cap();
    global $wpdb;
    $t = asan_lib_tbl( 'students' );

    if ( isset( $_POST['asan_lib_add_student'] ) && check_admin_referer( 'asan_lib_student' ) ) {
        $wpdb->insert( $t, array(
            'student_code' => sanitize_text_field( wp_unslash( $_POST['student_code'] ?? '' ) ),
            'name'         => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ),
            'email'        => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
            'phone'        => sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ),
            'class'        => sanitize_text_field( wp_unslash( $_POST['class'] ?? '' ) ),
            'created_at'   => current_time( 'mysql' ),
        ) );
        echo '<div class="notice notice-success"><p>Student added.</p></div>';
    }
    if ( isset( $_GET['delete'] ) && check_admin_referer( 'asan_lib_del_student' ) ) {
        $wpdb->delete( $t, array( 'id' => (int) $_GET['delete'] ) );
        echo '<div class="notice notice-success"><p>Student deleted.</p></div>';
    }

    $rows = asan_lib_get_students();
    ?>
    <div class="wrap asan-lib">
        <h1>Students</h1>
        <h2>Add Student</h2>
        <form method="post" class="asan-form">
            <?php wp_nonce_field( 'asan_lib_student' ); ?>
            <input name="student_code" placeholder="Student code" required>
            <input name="name" placeholder="Full name" required>
            <input name="email" placeholder="Email" type="email">
            <input name="phone" placeholder="Phone">
            <input name="class" placeholder="Class">
            <button class="button button-primary" name="asan_lib_add_student" value="1">Add</button>
        </form>

        <h2 style="margin-top:24px;">All Students</h2>
        <table class="widefat striped">
            <thead><tr><th>Code</th><th>Name</th><th>Email</th><th>Phone</th><th>Class</th><th></th></tr></thead>
            <tbody>
            <?php foreach ( $rows as $r ): ?>
                <tr>
                    <td><?php echo esc_html( $r->student_code ); ?></td>
                    <td><?php echo esc_html( $r->name ); ?></td>
                    <td><?php echo esc_html( $r->email ); ?></td>
                    <td><?php echo esc_html( $r->phone ); ?></td>
                    <td><?php echo esc_html( $r->class ); ?></td>
                    <td><a class="button-link-delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=asan-library-students&delete=' . $r->id ), 'asan_lib_del_student' ) ); ?>" onclick="return confirm('Delete this student?')">Delete</a></td>
                </tr>
            <?php endforeach; if ( ! $rows ) echo '<tr><td colspan="6">No students yet.</td></tr>'; ?>
            </tbody>
        </table>
    </div>
    <?php
}

/* ---------- Books ---------- */
function asan_lib_page_books() {
    asan_lib_require_cap();
    global $wpdb;
    $t = asan_lib_tbl( 'books' );

    if ( isset( $_POST['asan_lib_add_book'] ) && check_admin_referer( 'asan_lib_book' ) ) {
        $wpdb->insert( $t, array(
            'title'        => sanitize_text_field( wp_unslash( $_POST['title'] ?? '' ) ),
            'author'       => sanitize_text_field( wp_unslash( $_POST['author'] ?? '' ) ),
            'isbn'         => sanitize_text_field( wp_unslash( $_POST['isbn'] ?? '' ) ),
            'total_copies' => max( 1, (int) ( $_POST['total_copies'] ?? 1 ) ),
            'created_at'   => current_time( 'mysql' ),
        ) );
        echo '<div class="notice notice-success"><p>Book added.</p></div>';
    }
    if ( isset( $_GET['delete'] ) && check_admin_referer( 'asan_lib_del_book' ) ) {
        $wpdb->delete( $t, array( 'id' => (int) $_GET['delete'] ) );
        echo '<div class="notice notice-success"><p>Book deleted.</p></div>';
    }

    $rows = asan_lib_get_books();
    ?>
    <div class="wrap asan-lib">
        <h1>Books</h1>
        <h2>Add Book</h2>
        <form method="post" class="asan-form">
            <?php wp_nonce_field( 'asan_lib_book' ); ?>
            <input name="title" placeholder="Title" required>
            <input name="author" placeholder="Author">
            <input name="isbn" placeholder="ISBN">
            <input name="total_copies" type="number" min="1" value="1" placeholder="Copies">
            <button class="button button-primary" name="asan_lib_add_book" value="1">Add</button>
        </form>

        <h2 style="margin-top:24px;">All Books</h2>
        <table class="widefat striped">
            <thead><tr><th>Title</th><th>Author</th><th>ISBN</th><th>Total</th><th>Available</th><th></th></tr></thead>
            <tbody>
            <?php foreach ( $rows as $r ): ?>
                <tr>
                    <td><?php echo esc_html( $r->title ); ?></td>
                    <td><?php echo esc_html( $r->author ); ?></td>
                    <td><?php echo esc_html( $r->isbn ); ?></td>
                    <td><?php echo (int) $r->total_copies; ?></td>
                    <td><?php echo asan_lib_book_available_count( $r->id ); ?></td>
                    <td><a class="button-link-delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=asan-library-books&delete=' . $r->id ), 'asan_lib_del_book' ) ); ?>" onclick="return confirm('Delete this book?')">Delete</a></td>
                </tr>
            <?php endforeach; if ( ! $rows ) echo '<tr><td colspan="6">No books yet.</td></tr>'; ?>
            </tbody>
        </table>
    </div>
    <?php
}

/* ---------- Borrows ---------- */
function asan_lib_page_borrows() {
    asan_lib_require_cap();
    global $wpdb;
    $t = asan_lib_tbl( 'borrows' );

    if ( isset( $_POST['asan_lib_borrow'] ) && check_admin_referer( 'asan_lib_borrow' ) ) {
        $student_id = (int) ( $_POST['student_id'] ?? 0 );
        $book_id    = (int) ( $_POST['book_id'] ?? 0 );
        $days       = max( 1, (int) ( $_POST['days'] ?? 14 ) );
        if ( $student_id && $book_id && asan_lib_book_available_count( $book_id ) > 0 ) {
            $wpdb->insert( $t, array(
                'student_id'  => $student_id,
                'book_id'     => $book_id,
                'borrowed_at' => current_time( 'mysql' ),
                'due_at'      => date( 'Y-m-d H:i:s', current_time( 'timestamp' ) + $days * DAY_IN_SECONDS ),
                'notes'       => sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) ),
            ) );
            echo '<div class="notice notice-success"><p>Borrow recorded.</p></div>';
        } else {
            echo '<div class="notice notice-error"><p>Cannot borrow: missing fields or no copies available.</p></div>';
        }
    }
    if ( isset( $_GET['return'] ) && check_admin_referer( 'asan_lib_return' ) ) {
        $wpdb->update( $t, array( 'returned_at' => current_time( 'mysql' ) ), array( 'id' => (int) $_GET['return'] ) );
        echo '<div class="notice notice-success"><p>Marked as returned.</p></div>';
    }

    $students = asan_lib_get_students();
    $books    = asan_lib_get_books();
    $rows     = asan_lib_get_borrows();
    ?>
    <div class="wrap asan-lib">
        <h1>Borrow / Return</h1>
        <h2>New Borrow</h2>
        <form method="post" class="asan-form">
            <?php wp_nonce_field( 'asan_lib_borrow' ); ?>
            <select name="student_id" required>
                <option value="">— Student —</option>
                <?php foreach ( $students as $s ): ?>
                    <option value="<?php echo (int) $s->id; ?>"><?php echo esc_html( $s->name . ' (' . $s->student_code . ')' ); ?></option>
                <?php endforeach; ?>
            </select>
            <select name="book_id" required>
                <option value="">— Book —</option>
                <?php foreach ( $books as $b ): $avail = asan_lib_book_available_count( $b->id ); ?>
                    <option value="<?php echo (int) $b->id; ?>" <?php disabled( $avail, 0 ); ?>>
                        <?php echo esc_html( $b->title ) . ' — ' . $avail . ' available'; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input name="days" type="number" min="1" value="14" title="Loan days">
            <input name="notes" placeholder="Notes (optional)">
            <button class="button button-primary" name="asan_lib_borrow" value="1">Borrow</button>
        </form>

        <h2 style="margin-top:24px;">All Records</h2>
        <table class="widefat striped">
            <thead><tr><th>Student</th><th>Book</th><th>Borrowed</th><th>Due</th><th>Returned</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ( $rows as $r ):
                $is_returned = ! empty( $r->returned_at );
                $is_overdue  = ! $is_returned && strtotime( $r->due_at ) < current_time( 'timestamp' );
                $status = $is_returned ? 'Returned' : ( $is_overdue ? 'Overdue' : 'Active' );
                $cls = $is_returned ? 'ok' : ( $is_overdue ? 'warn' : 'info' );
            ?>
                <tr>
                    <td><?php echo esc_html( $r->student_name . ' (' . $r->student_code . ')' ); ?></td>
                    <td><?php echo esc_html( $r->book_title ); ?></td>
                    <td><?php echo esc_html( $r->borrowed_at ); ?></td>
                    <td><?php echo esc_html( $r->due_at ); ?></td>
                    <td><?php echo esc_html( $r->returned_at ?: '—' ); ?></td>
                    <td><span class="asan-pill asan-<?php echo $cls; ?>"><?php echo $status; ?></span></td>
                    <td>
                        <?php if ( ! $is_returned ): ?>
                            <a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=asan-library-borrows&return=' . $r->id ), 'asan_lib_return' ) ); ?>">Mark Returned</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; if ( ! $rows ) echo '<tr><td colspan="7">No records yet.</td></tr>'; ?>
            </tbody>
        </table>
    </div>
    <?php
}
