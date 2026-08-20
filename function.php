<?php
function check_login()
{
    if (empty($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
}

?>