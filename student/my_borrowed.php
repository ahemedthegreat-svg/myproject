<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../index.php");
    exit();
}

include("../includes/db_connect.php");
include("../includes/header.php");

// Get student ID
$student = mysqli_query($conn, "SELECT id FROM students WHERE user_id='".$_SESSION['user_id']."'");
$student_id = mysqli_fetch_assoc($student)['id'];

// Fetch borrowed books
$borrowed = mysqli_query($conn, "
SELECT books.title, borrow_records.borrow_date, borrow_records.due_date, borrow_records.return_date, fines.amount AS fine, fines.paid
FROM borrow_records
JOIN book_copies ON borrow_records.copy_id = book_copies.id
JOIN books ON book_copies.book_id = books.id
LEFT JOIN fines ON borrow_records.id = fines.borrow_id
WHERE borrow_records.student_id='$student_id'
ORDER BY borrow_records.borrow_date DESC
");
?>

<div class="container">
    <h2>My Borrowed Books</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>Book</th>
            <th>Borrow Date</th>
            <th>Due Date</th>
            <th>Return Date</th>
            <th>Fine (ETB)</th>
            <th>Paid</th>
        </tr>
        <?php while($b = mysqli_fetch_assoc($borrowed)){ ?>
        <tr>
            <td><?php echo $b['title']; ?></td>
            <td><?php echo $b['borrow_date']; ?></td>
            <td><?php echo $b['due_date']; ?></td>
            <td><?php echo $b['return_date'] ? $b['return_date'] : 'Not returned'; ?></td>
            <td><?php echo $b['fine'] ? $b['fine'] : 0; ?></td>
            <td><?php echo $b['paid'] ? $b['paid'] : '-'; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php
include("../includes/footer.php");
?>
