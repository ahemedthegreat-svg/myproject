<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}

include("../includes/header.php");
?>

<div class="container">
    <h2>Welcome Admin</h2>
    <div class="admin-menu">
        <ul>
            <li><a href="manage_categories.php">Manage Categories</a></li>
            <li><a href="manage_authors.php">Manage Authors</a></li>
            <li><a href="manage_books.php">Manage Books</a></li>
            <li><a href="manage_copies.php">Manage Book Copies</a></li>
            <li><a href="manage_students.php">Manage Students</a></li>
            <li><a href="manage_staff.php">Manage Staff</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>
</div>

<?php
include("../includes/footer.php");
?>
