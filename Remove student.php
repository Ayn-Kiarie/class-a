<?php
$conn = mysqli_connect("localhost", "root", "", "school_db");

// Delete logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM students WHERE id=$id");
    echo "Student deleted!";
}

// Display students
$result = mysqli_query($conn, "SELECT * FROM students");

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['name'] . " 
    <a href='?delete={$row['id']}' 
    onclick=\"return confirm('Are you sure?')\">Delete</a><br>";
}
?>