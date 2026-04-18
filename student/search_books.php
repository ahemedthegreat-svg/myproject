<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../index.php");
    exit();
}

include("../includes/db_connect.php");
include("../includes/header.php");

// Search query
$books = [];
if(isset($_GET['search'])){
    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
    $query = "SELECT books.title, authors.name AS author, categories.name AS category
              FROM books
              JOIN authors ON books.author_id = authors.id
              JOIN categories ON books.category_id = categories.id
              WHERE books.title LIKE '%$keyword%' OR authors.name LIKE '%$keyword%' OR categories.name LIKE '%$keyword%'";
    $books = mysqli_query($conn, $query);
}
?>

<div class="container">
    <h2>Search Books</h2>
    <form method="GET" onsubmit="return validateSearchForm();">
        <input type="text" name="keyword" placeholder="Search by title, author, or category" id="search" required>
        <button type="submit" name="search">Search</button>
    </form>

    <?php if(!empty($books)){ ?>
        <h3>Results:</h3>
        <table border="1" cellpadding="5">
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
            </tr>
            <?php while($b = mysqli_fetch_assoc($books)){ ?>
            <tr>
                <td><?php echo $b['title']; ?></td>
                <td><?php echo $b['author']; ?></td>
                <td><?php echo $b['category']; ?></td>
            </tr>
            <?php } ?>
        </table>
    <?php } ?>
</div>

<?php
include("../includes/footer.php");
?>
