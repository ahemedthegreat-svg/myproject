<?php
session_start();

// Staff access protection
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: ../index.php");
    exit();
}

include("../includes/header.php");
?>

<div class="container">
    <h2>Staff Dashboard</h2>

    <div class="dashboard-menu">
        <ul>
            <li><a href="issue_book.php">Issue Book</a></li>
            <li><a href="return_book.php">Return Book</a></li>
            <li><a href="view_borrowed.php">View Borrowed Books</a></li>
            <li class="logout"><a href="../logout.php">Logout</a></li>
        </ul>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
