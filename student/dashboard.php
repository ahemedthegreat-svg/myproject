<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../index.php");
    exit();
}

include("../includes/header.php");
?>

<div class="container">
    <h2>Welcome Student</h2>
    <ul>
        <li><a href="search_books.php">Search Books</a></li>
        <li><a href="my_borrowed.php">My Borrowed Books</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</div>
    <link rel="stylesheet" href="../assets/css/style.css">


<?php

include("../includes/footer.php");
?>
