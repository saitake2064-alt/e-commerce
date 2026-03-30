<?php
include("connection/connection.php");

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users (name,email,password)
                  VALUES ('$name','$email','$password')");

    echo "Registered Successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sample Form</title>
</head>
<body>

    <h2>Contact Form</h2>

    <form action="/submit" method="post">
        
        <!-- Name -->
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <!-- Email -->
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <!-- Password -->
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password"><br><br>

        <label for="cpassword">Password:</label><br>
        <input type="password" id="cpassword" name="cpassword"><br><br>



        <!-- Submit -->
        <input type="submit" value="Submit">

    </form>

</body>
</html>