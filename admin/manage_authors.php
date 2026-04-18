<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}
include("../includes/db_connect.php");
include("../includes/header.php");

// Add author
if(isset($_POST['add'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    mysqli_query($conn, "INSERT INTO authors (name) VALUES ('$name')");
}

// Delete author
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM authors WHERE id='$id'");
}

// Fetch authors
$result = mysqli_query($conn, "SELECT * FROM authors");
?>

<div class="container">
    <h2>Manage Authors</h2>
    <form method="POST" class="mb-3">
        <input type="text" name="name" class="form-control mb-2" placeholder="New Author" id="author_name" required>
        <button class="btn btn-success" name="add">Add Author</button>
    </form>

    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)){ ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['name']; ?></td>
                <td><a href="?delete=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
