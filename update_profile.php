<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "lab10");

$new_email = $_POST['new_email'];
$username = $_SESSION['username'];

$update = "UPDATE user SET email='$new_email' WHERE username='$username'";
mysqli_query($conn, $update);

header("Location: profile.php");
exit();
?>
