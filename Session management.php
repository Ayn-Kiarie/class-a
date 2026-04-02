<?php
session_start();

if (isset($_POST['login'])) {
    if ($_POST['username'] == "admin" && $_POST['password'] == "1234") {
        $_SESSION['user'] = $_POST['username'];
    } else {
        echo "Invalid credentials";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ?");
}

// Protect page
if (!isset($_SESSION['user'])) {
?>
<form method="POST">
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    <button name="login">Login</button>
</form>
<?php
} else {
    echo "Welcome " . $_SESSION['user'];
    echo "<br><a href='?logout=true'>Logout</a>";
}
?>