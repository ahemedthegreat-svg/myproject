<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}
include("../includes/db_connect.php");
include("../includes/header.php");

// Fetch books
$books = mysqli_query($conn, "SELECT * FROM books");

// Add copy
if(isset($_POST['add'])){
    $book_id = $_POST['book_id'];
    $copy_number = $_POST['copy_number'];
    mysqli_query($conn, "INSERT INTO book_copies (book_id, copy_number) VALUES ('$book_id','$copy_number')");
}

// Delete copy
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM book_copies WHERE id='$id'");
}

// Fetch copies
$copies = mysqli_query($conn, "SELECT book_copies.id, books.title, book_copies.copy_number, book_copies.status
FROM book_copies
JOIN books ON book_copies.book_id=books.id");
?>

<div class="container">
    <h2>Manage Book Copies</h2>
    <form method="POST" class="mb-3">
        <select name="book_id" class="form-select mb-2" required>
            <option value="">Select Book</option>
            <?php while($b = mysqli_fetch_assoc($books)){ ?>
            <option value="<?= $b['id']; ?>"><?= $b['title']; ?></option>
            <?php } ?>
        </select>
        <input type="number" name="copy_number" class="form-control mb-2" placeholder="Copy Number" required>
        <button class="btn btn-success" name="add">Add Copy</button>
    </form>

    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Book</th><th>Copy #</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            <?php while($c = mysqli_fetch_assoc($copies)){ ?>
            <tr>
                <td><?= $c['id']; ?></td>
                <td><?= $c['title']; ?></td>
                <td><?= $c['copy_number']; ?></td>
                <td><?= $c['status']; ?></td>
                <td><a href="?delete=<?= $c['id']; ?>" class="btn btn-danger btn-sm">Delete</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
