<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "school_db");

// LOGIN
if (isset($_POST['login'])) {
    if ($_POST['username'] == "admin" && $_POST['password'] == "1234") {
        $_SESSION['user'] = "admin";
    }
}

// LOGOUT
if (isset($_GET['logout'])) {
    session_destroy();
}

// ADD STUDENT
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    mysqli_query($conn, "INSERT INTO students (name,email,course)
    VALUES ('$name','$email','$course')");
}

// DELETE
if (isset($_GET['delete'])) {
    mysqli_query($conn, "DELETE FROM students WHERE id=".$_GET['delete']);
}

// UI
if (!isset($_SESSION['user'])) {
?>
<form method="POST">
    <input name="username"><br>
    <input type="password" name="password"><br>
    <button name="login">Login</button>
</form>
<?php
} else {
?>
<h3>Student System</h3>

<form method="POST">
    <input name="name" placeholder="Name">
    <input name="email" placeholder="Email">
    <input name="course" placeholder="Course">
    <button name="add">Add</button>
</form>

<?php
$result = mysqli_query($conn, "SELECT * FROM students");

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['name'] . " 
    <a href='?delete=".$row['id']."'>Delete</a><br>";
}
?>

<a href="?logout=true">Logout</a>

<?php } ?>