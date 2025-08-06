<?php

include 'connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username and password are required.";
        header('Location: ../index.php');
        exit();
    }

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = $username;
            header('Location: ../welcome.php');
            exit();
        }
    }

    $_SESSION['error'] = "Invalid username or password.";
    header('Location: ../index.php');
    exit();

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username and password are required.";
        header('Location: ../register.php');
        exit();
    }

    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "Username already taken. Please choose another.";
        $stmt->close();
        header('Location: ../register.php');
        exit();
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $insert_stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $insert_stmt->bind_param("ss", $username, $hashedPassword);

        if ($insert_stmt->execute()) {
            $_SESSION['message'] = "Registration successful! You can now log in.";
            $insert_stmt->close();
            $conn->close();
            header('Location: ../index.php');
            exit();
        } else {
            $_SESSION['error'] = "An error occurred during registration. Please try again.";
            $insert_stmt->close();
            $conn->close();
            header('Location: ../register.php');
            exit();
        }
    }
} else {
    header('Location: ../index.php');
    exit();
}
?>