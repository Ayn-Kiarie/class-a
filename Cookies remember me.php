<?php
if (isset($_POST['login'])) {
    $username = $_POST['username'];

    if (isset($_POST['remember'])) {
        setcookie("user", $username, time() + (7 * 24 * 60 * 60));
    }
}
?>

<form method="POST">
    Username: 
    <input type="text" name="username" 
        value="<?php echo $_COOKIE['user'] ?? ''; ?>"><br>

    <input type="checkbox" name="remember"> Remember Me<br>
    <button name="login">Login</button>
</form>