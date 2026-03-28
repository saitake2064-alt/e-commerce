<?php
session_start();
include("connection/connection.php");

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $result->fetch_assoc();

    if(password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['name'];
        echo "Login successful!";
    } else {
        echo "Invalid credentials";
    }
}
?>

<form method="POST">
    <input type="email" name="email"><br>
    <input type="password" name="password"><br>
    <button name="login">Login</button>
</form>

