<?php
session_start();
include("header.php");
include "connection.php";
if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = '$email'";

    $result = mysqli_query($con, $query);
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])){
            $_SESSION['user']=$user;
            header("location:home.php");
        } else {
            echo "Wrong password";
        }
    } else {
        echo "Email not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="Css/style.css"></link>
</head>

<body>
    <div class="login-container">
    <h2>Login</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="login">Login</button>
        <p class="signup-link">
            Don't have an account?
            <a href="signup.php">Sign Up</a>
        </p>
    </form>
    </div> 
    <?php include("footer.php"); ?>

</body>
</html>