<?php
// Connect to database
$conn = mysqli_connect("localhost", "root", "", "school_db");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Query data
$result = mysqli_query($conn, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>

<h2>Student Records</h2>

<?php
if (mysqli_num_rows($result) > 0) {
    echo "<p>Showing " . mysqli_num_rows($result) . " students</p>";

    echo "<table border='1' cellpadding='10'>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
            </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>" . $row['id'] . "</td>
                <td>" . $row['name'] . "</td>
                <td>" . $row['email'] . "</td>
                <td>" . $row['course'] . "</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No students found.</p>";
}
?>

</body>
</html>