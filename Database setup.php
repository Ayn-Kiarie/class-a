<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "school_db";
$conn = mysqli_connect($host, $user, $password);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Connected to MySQL server successfully.<br>";
}
$db_select = mysqli_select_db($conn, $dbname);
if (!$db_select) {
    die("Database selection failed: " . mysqli_connect_error());
} else {
    echo "Connected to database successfully.";
}
?>
