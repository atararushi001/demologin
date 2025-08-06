<?php

include 'include/connection.php';

// Delete existing admin user if exists
$stmt = $conn->prepare("DELETE FROM users WHERE username = 'admin'");
$stmt->execute();

// Create new admin user with proper hash
$username = 'admin';
$password = 'admin';
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

echo "Creating admin user...<br>";
echo "Username: " . $username . "<br>";
echo "Plain password: " . $password . "<br>";
echo "Hashed password: " . $hashedPassword . "<br>";

$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashedPassword);

if ($stmt->execute()) {
    echo "<br>Admin user created successfully!<br>";
    echo "You can now login with username: admin and password: admin";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>