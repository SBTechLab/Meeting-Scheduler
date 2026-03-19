<?php
include 'db.php';

$username = 'sb';
$password = password_hash('sb2002', PASSWORD_DEFAULT);

$check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM users WHERE username='$username'"));
if (!$check) {
    mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$password')");
    echo "<p style='font-family:Arial;color:green;text-align:center;margin-top:50px'> Admin user created! <a href='login.php'>Go to Login</a></p>";
} else {
    echo "<p style='font-family:Arial;color:blue;text-align:center;margin-top:50px'>ℹ Admin already exists. <a href='login.php'>Go to Login</a></p>";
}
?>
