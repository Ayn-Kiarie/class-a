<?php
$conn = mysqli_connect("localhost", "root", "", "school_db");

if (isset($_POST['submit'])) {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $course = htmlspecialchars(trim($_POST['course']));

    // Duplicate check
    $check = mysqli_query($conn, "SELECT * FROM students WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        echo "Email already exists!";
    } else {
        $query = "INSERT INTO students (name, email, course)
                  VALUES ('$name', '$email', '$course')";

        if (mysqli_query($conn, $query)) {
            echo "Student added successfully!";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<form method="POST">
    Name: <input type="text" name="name"><br>
    Email: <input type="text" name="email"><br>
    Course: <input type="text" name="course"><br>
    <button type="submit" name="submit">Add Student</button>
</form>