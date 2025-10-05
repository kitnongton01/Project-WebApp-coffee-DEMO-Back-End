<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        header("Location: index.php?error=empty");
        exit();
    }

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Support both hashed and plaintext stored passwords.
        $stored = $user['password'];
        $ok = false;
        // First try password_verify (works for hashed passwords). If stored is plaintext,
        // password_verify will simply return false and we then fallback to direct compare.
        if (!empty($stored) && password_verify($password, $stored)) {
            $ok = true;
        } elseif ($password === $stored) {
            $ok = true;
        }

        if ($ok) {
            // Successful login
            $_SESSION['username'] = $user['username'];
            // Redirect back to index.php and show profile popup
            header("Location: index.php?show=profile");
            exit();
        } else {
            // Wrong password
            header("Location: index.php?error=wrong_password");
            exit();
        }
    } else {
        // User not found
        header("Location: index.php?error=not_found");
        exit();
    }
}
