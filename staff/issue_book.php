<?php
session_start();

// Staff access protection
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../index.php");
    exit();
}

include("../includes/db_connect.php");
include("../includes/header.php");

// =========================
// Issue Book Form Handling
// =========================
if (isset($_POST['issue'])) {

    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $copy_id    = mysqli_real_escape_string($conn, $_POST['copy_id']);

    $borrow_date = date('Y-m-d');
    $due_date    = date('Y-m-d', strtotime('+14 days')); // 14 days due

    // Check book copy status
    $check = mysqli_query($conn, "SELECT status FROM book_copies WHERE id='$copy_id'");

    if ($check && mysqli_num_rows($check) == 1) {

        $row = mysqli_fetch_assoc($check);

        if ($row['status'] == 'available') {

            // Insert borrow record
            mysqli_query($conn, "
                INSERT INTO borrow_records (student_id, copy_id, borrow_date, due_date)
                VALUES ('$student_id', '$copy_id', '$borrow_date', '$due_date')
            ");

            // Update book copy status
            mysqli_query($conn, "
                UPDATE book_copies SET status='borrowed' WHERE id='$copy_id'
            ");

            $msg = "Book issued successfully!";
        } else {
            $error = "This book copy is already borrowed!";
        }

    } else {
        $error = "Invalid book copy selected!";
    }
}

// =========================
// Fetch Students & Books
// =========================
$students = mysqli_query($conn, "SELECT id, full_name FROM students");

$copies = mysqli_query($conn, "
    SELECT book_copies.id, books.title
    FROM book_copies
    JOIN books ON book_copies.book_id = books.id
    WHERE book_copies.status = 'available'
");
?>

<div class="container mt-4">
    <h2>Issue Book</h2>

    <?php if (isset($msg)) { ?>
        <div style="color: green;"><?php echo $msg; ?></div>
    <?php } ?>

    <?php if (isset($error)) { ?>
        <div style="color: red;"><?php echo $error; ?></div>
    <?php } ?>

<form method="POST" onsubmit="return validateIssueBookForm();">

        <label>Student</label>
<select name="student_id" id="student_id" required>
            <option value="">-- Select Student --</option>
            <?php while ($s = mysqli_fetch_assoc($students)) { ?>
                <option value="<?php echo $s['id']; ?>">
                    <?php echo htmlspecialchars($s['full_name']); ?>
                </option>
            <?php } ?>
        </select>
        <br><br>

        <label>Book</label>
<select name="copy_id" id="copy_id" required>
            <option value="">-- Select Book --</option>
            <?php while ($c = mysqli_fetch_assoc($copies)) { ?>
                <option value="<?php echo $c['id']; ?>">
                    <?php echo htmlspecialchars($c['title']); ?>
                </option>
            <?php } ?>
        </select>
        <br><br>

        <button type="submit" name="issue">Issue Book</button>
    </form>

    <br>
    <a href="../logout.php" class="btn btn-danger">Logout</a>
</div>

<?php
include("../includes/footer.php");
?>
