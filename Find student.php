<?php
$conn = mysqli_connect("localhost", "root", "", "school_db");

?>

<form method="GET">
    <input type="text" name="search">
    <button type="submit">Search</button>
</form>

<?php
if (isset($_GET['search'])) {
    $search = strtolower($_GET['search']);

    $query = "SELECT * FROM students 
              WHERE name LIKE '%$search%' 
              OR course LIKE '%$search%'";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo $row['name'] . " - " . $row['course'] . "<br>";
        }
    } else {
        echo "No matches found.";
    }
}
?>