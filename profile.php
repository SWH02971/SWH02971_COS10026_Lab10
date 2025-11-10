<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "lab10");

$username = $_SESSION['username'];

$query = "SELECT * FROM user WHERE username='$username'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<h1>Welcome, <?php echo $user['username']; ?></h1>

<p>Email: <?php echo $user['email']; ?></p>

<!-- Edit Email Form -->
<h3>Edit Email</h3>
<form action="update_profile.php" method="POST">
    <input type="email" name="new_email" value="<?php echo $user['email']; ?>">
    <button type="submit">Update</button>
</form>
