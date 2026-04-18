<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff'){
    header("Location: ../index.php");
    exit();
}
include("../includes/db_connect.php");
include("../includes/header.php");

$borrowed = mysqli_query($conn, "
SELECT borrow_records.id, students.full_name, books.title, borrow_records.borrow_date, borrow_records.due_date, borrow_records.return_date
FROM borrow_records
JOIN students ON borrow_records.student_id=students.id
JOIN book_copies ON borrow_records.copy_id=book_copies.id
JOIN books ON book_copies.book_id=books.id
ORDER BY borrow_records.borrow_date DESC
");
?>

<div class="container">
    <h2>All Borrowed Books</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Book</th>
                <th>Student</th>
                <th>Borrow Date</th>
                <th>Due Date</th>
                <th>Return Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while($b = mysqli_fetch_assoc($borrowed)){ ?>
            <tr>
                <td><?= $b['title']; ?></td>
                <td><?= $b['full_name']; ?></td>
                <td><?= $b['borrow_date']; ?></td>
                <td><?= $b['due_date']; ?></td>
                <td><?= $b['return_date'] ? $b['return_date'] : 'Not returned'; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
<a href="../logout.php" class="btn btn-danger">Logout</a>
