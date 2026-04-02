<?php
$conn = mysqli_connect("localhost", "root", "", "school_db");

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    if (empty($name)) {
        echo "Name is required<br>";
    }

    if (empty($email)) {
        echo "Email is required<br>";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format<br>";
    }

    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
}
?>

<form method="POST">
    Name: <input type="text" name="name"><br>
    Email: <input type="text" name="email"><br>
    <button name="submit">Submit</button>
</form>