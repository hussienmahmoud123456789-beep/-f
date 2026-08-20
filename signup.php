<?php

session_start();

include("header.php");
include "connection.php";

if (isset($_POST['signup'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $Confirm_password = $_POST['Confirm_password'];

    if ($password != $Confirm_password) {

        echo "passwords not match";

    } else {

        $password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (username, email, password)
                  VALUES ('$username', '$email', '$password')";

        $result = mysqli_query($con, $query);

        if ($result) {

            $user_id = mysqli_insert_id($con);

            $_SESSION['user'] = [
                'id' => $user_id,
                'username' => $username,
                'email' => $email,
                'role' => 1
            ];

            header("Location: home.php");
            exit;

        } else {

            echo "Error: " . mysqli_error($con);

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign Up</title>

    <link rel="stylesheet" href="Css/style.css"/>

</head>

<body>

<div class="login-container">

    <h2>Create Account</h2>

    <form method="POST">

        <input type="text" name="username" placeholder="Username" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <input type="password" name="Confirm_password" placeholder="Confirm Password" required>

        <button type="submit" name="signup">Sign Up</button>

    </form>

</div>

<?php include("footer.php"); ?>

</body>

</html>