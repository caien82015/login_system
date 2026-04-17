<?php
include "db.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username && $password) {

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) 
            VALUES ('$username', '$hashedPassword')";

    if ($conn->query($sql)) {
        echo "Register success! <a href='login.html'>Login</a>";
    } else {
        echo "Error: " . $conn->error;
    }

} else {
    echo "Please fill all fields.";
}
?>