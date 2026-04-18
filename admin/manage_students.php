<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}
include("../includes/db_connect.php");
include("../includes/header.php");

// Add student (also create a user)
if(isset($_POST['add'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $student_number = mysqli_real_escape_string($conn, $_POST['student_number']);
    $program = mysqli_real_escape_string($conn, $_POST['program']);

    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username','$password','student')");
    $user_id = mysqli_insert_id($conn);
    mysqli_query($conn, "INSERT INTO students (user_id, full_name, student_number, program) VALUES ('$user_id','$full_name','$student_number','$program')");
}

// Fetch students
$students = mysqli_query($conn, "SELECT students.id, students.full_name, students.student_number, students.program, users.username
FROM students
JOIN users ON students.user_id=users.id");

// Delete student
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $user_id = mysqli_fetch_assoc(mysqli_query($conn, "SELECT user_id FROM students WHERE id='$id'"))['user_id'];
    mysqli_query($conn, "DELETE FROM students WHERE id='$id'");
    mysqli_query($conn, "DELETE FROM users WHERE id='$user_id'");
}
?>

<div class="container">
    <h2>Manage Students</h2>
    <form method="POST" class="mb-3">
        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
        <input type="text" name="full_name" class="form-control mb-2" placeholder="Full Name" required>
        <input type="text" name="student_number" class="form-control mb-2" placeholder="Student Number" required>
        <input type="text" name="program" class="form-control mb-2" placeholder="Program">
        <button class="btn btn-success" name="add">Add Student</button>
    </form>

    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Full Name</th><th>Username</th><th>Student #</th><th>Program</th><th>Action</th></tr></thead>
        <tbody>
            <?php while($s = mysqli_fetch_assoc($students)){ ?>
            <tr>
                <td><?= $s['id']; ?></td>
                <td><?= $s['full_name']; ?></td>
                <td><?= $s['username']; ?></td>
                <td><?= $s['student_number']; ?></td>
                <td><?= $s['program']; ?></td>
                <td><a href="?delete=<?= $s['id']; ?>" class="btn btn-danger btn-sm">Delete</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
