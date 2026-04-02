<?php
$conn = mysqli_connect("localhost", "root", "", "school_db");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    mysqli_query($conn, "UPDATE students 
        SET name='$name', email='$email', course='$course' 
        WHERE id=$id");

    echo "Record updated!";
}
?>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $row['name'] ?? ''; ?>"><br>
    Email: <input type="text" name="email" value="<?php echo $row['email'] ?? ''; ?>"><br>
    Course: <input type="text" name="course" value="<?php echo $row['course'] ?? ''; ?>"><br>
    <button name="update">Update</button>
</form>
