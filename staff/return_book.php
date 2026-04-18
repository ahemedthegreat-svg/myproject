<?php
session_start();

// Staff access protection
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../index.php");
    exit();
}

include("../includes/db_connect.php");
include("../includes/header.php");

// =======================
// Process Book Return
// =======================
if (isset($_POST['return'])) {

    $borrow_id = mysqli_real_escape_string($conn, $_POST['borrow_id']);

    // Fetch borrow record
    $borrow = mysqli_query($conn, "SELECT * FROM borrow_records WHERE id='$borrow_id'");

    if ($borrow && mysqli_num_rows($borrow) == 1) {

        $b = mysqli_fetch_assoc($borrow);

        $return_date = date('Y-m-d');

        // Update borrow record
        mysqli_query($conn, "
            UPDATE borrow_records 
            SET return_date='$return_date' 
            WHERE id='$borrow_id'
        ");

        // Update book copy status
        mysqli_query($conn, "
            UPDATE book_copies 
            SET status='available' 
            WHERE id='".$b['copy_id']."'
        ");

        // =======================
        // Fine Calculation
        // =======================
        $due = strtotime($b['due_date']);
        $ret = strtotime($return_date);

        $late_days = max(0, floor(($ret - $due) / (60 * 60 * 24)));
        $fine_amount = $late_days * 5; // 5 ETB per day

        if ($fine_amount > 0) {
            mysqli_query($conn, "
                INSERT INTO fines (borrow_id, amount)
                VALUES ('".$b['id']."', '$fine_amount')
            ");
        }

        $msg = "Book returned successfully!";
    } else {
        $error = "Invalid borrow record selected!";
    }
}

// =======================
// Fetch Borrowed Books
// =======================
$borrowed = mysqli_query($conn, "
    SELECT 
        borrow_records.id,
        students.full_name,
        books.title,
        borrow_records.borrow_date,
        borrow_records.due_date
    FROM borrow_records
    JOIN students ON borrow_records.student_id = students.id
    JOIN book_copies ON borrow_records.copy_id = book_copies.id
    JOIN books ON book_copies.book_id = books.id
    WHERE borrow_records.return_date IS NULL
");
?>

<div class="container mt-4">
    <h2>Return Book</h2>

    <?php if (isset($msg)) { ?>
        <div style="color: green;"><?php echo $msg; ?></div>
    <?php } ?>

    <?php if (isset($error)) { ?>
        <div style="color: red;"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST" onsubmit="return validateReturnBookForm();">
        <label>Select Borrowed Book</label>
        <select name="borrow_id" required>
            <option value="">-- Select --</option>
            <?php while ($row = mysqli_fetch_assoc($borrowed)) { ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php
                        echo htmlspecialchars($row['title']) .
                        " - " .
                        htmlspecialchars($row['full_name']);
                    ?>
                </option>
            <?php } ?>
        </select>
        <br><br>

        <button type="submit" name="return">Return Book</button>
    </form>

    <br>
    <a href="../logout.php" class="btn btn-danger">Logout</a>
</div>

<?php
include("../includes/footer.php");
?>
