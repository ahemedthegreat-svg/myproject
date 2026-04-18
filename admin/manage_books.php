<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}
include("../includes/db_connect.php");
include("../includes/header.php");

// Fetch authors and categories
$authors = mysqli_query($conn, "SELECT * FROM authors");
$categories = mysqli_query($conn, "SELECT * FROM categories");

// Add book
if(isset($_POST['add'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author_id = $_POST['author_id'];
    $category_id = $_POST['category_id'];
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    mysqli_query($conn, "INSERT INTO books (title, author_id, category_id, isbn) VALUES ('$title','$author_id','$category_id','$isbn')");
}

// Delete book
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM books WHERE id='$id'");
}

// Fetch books
$books = mysqli_query($conn, "SELECT books.id, books.title, authors.name AS author, categories.name AS category, books.isbn 
FROM books 
JOIN authors ON books.author_id=authors.id 
JOIN categories ON books.category_id=categories.id");
?>

<div class="container">
    <h2>Manage Books</h2>
    <form method="POST" class="mb-3" onsubmit="return validateBookForm();">
        <input type="text" name="title" class="form-control mb-2" placeholder="Book Title" id="title" required>
        <select name="author_id" class="form-select mb-2" id="author_id" required>
            <option value="">Select Author</option>
            <?php while($a = mysqli_fetch_assoc($authors)){ ?>
            <option value="<?= $a['id']; ?>"><?= $a['name']; ?></option>
            <?php } ?>
        </select>
        <select name="category_id" class="form-select mb-2" id="category_id" required>
            <option value="">Select Category</option>
            <?php mysqli_data_seek($categories, 0); while($c = mysqli_fetch_assoc($categories)){ ?>
            <option value="<?= $c['id']; ?>"><?= $c['name']; ?></option>
            <?php } ?>
        </select>
        <input type="text" name="isbn" class="form-control mb-2" placeholder="ISBN">
        <button class="btn btn-success" name="add">Add Book</button>
    </form>

    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>ISBN</th><th>Action</th></tr></thead>
        <tbody>
            <?php while($b = mysqli_fetch_assoc($books)){ ?>
            <tr>
                <td><?= $b['id']; ?></td>
                <td><?= $b['title']; ?></td>
                <td><?= $b['author']; ?></td>
                <td><?= $b['category']; ?></td>
                <td><?= $b['isbn']; ?></td>
                <td><a href="?delete=<?= $b['id']; ?>" class="btn btn-danger btn-sm">Delete</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
