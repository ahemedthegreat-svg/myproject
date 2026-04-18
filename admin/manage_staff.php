<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}
include("../includes/db_connect.php");
include("../includes/header.php");

// Add staff (also create user)
if(isset($_POST['add'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $role_title = mysqli_real_escape_string($conn, $_POST['role_title']);

    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username','$password','staff')");
    $user_id = mysqli_insert_id($conn);
    mysqli_query($conn, "INSERT INTO staff (user_id, full_name, role_title) VALUES ('$user_id','$full_name','$role_title')");
}

// Fetch staff
$staff = mysqli_query($conn, "SELECT staff.id, staff.full_name, staff.role_title, users.username 
FROM staff 
JOIN users ON staff.user_id=users.id");

// Delete staff
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $user_id = mysqli_fetch_assoc(mysqli_query($conn, "SELECT user_id FROM staff WHERE id='$id'"))['user_id'];
    mysqli_query($conn, "DELETE FROM staff WHERE id='$id'");
    mysqli_query($conn, "DELETE FROM users WHERE id='$user_id'");
}
?>

<div class="container">
    <h2>Manage Staff</h2>
    <form method="POST" class="mb-3">
        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
        <input type="text" name="full_name" class="form-control mb-2" placeholder="Full Name" required>
        <input type="text" name="role_title" class="form-control mb-2" placeholder="Role Title" required>
        <button class="btn btn-success" name="add">Add Staff</button>
    </form>

    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Full Name</th><th>Username</th><th>Role</th><th>Action</th></tr></thead>
        <tbody>
            <?php while($s = mysqli_fetch_assoc($staff)){ ?>
            <tr>
                <td><?= $s['id']; ?></td>
                <td><?= $s['full_name']; ?></td>
                <td><?= $s['username']; ?></td>
                <td><?= $s['role_title']; ?></td>
                <td><a href="?delete=<?= $s['id']; ?>" class="btn btn-danger btn-sm">Delete</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
