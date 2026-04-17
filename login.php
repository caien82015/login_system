<?php
include "db.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username && $password) {

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            echo "Login successful! Welcome, " . $username;
        } else {
            echo "Wrong password!";
        }

    } else {
        echo "User not found!";
    }

} else {
    echo "Please login from login page.";
}
?>