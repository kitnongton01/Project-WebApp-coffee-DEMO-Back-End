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
        $stored = $user['password'];
        $ok = false;
        if (!empty($stored) && password_verify($password, $stored)) {
            $ok = true;
        } elseif ($password === $stored) {
            $ok = true;
        }

        if ($ok) {
            $_SESSION['username'] = $user['username'];
            // Migrate any cart items created in this session to the logged-in user
            $sess = session_id();
            if ($sess) {
                $migrate = $conn->prepare("UPDATE cart_items SET username = ? WHERE session_key = ? AND (username IS NULL OR username = '')");
                if ($migrate) {
                    $migrate->bind_param('ss', $_SESSION['username'], $sess);
                    $migrate->execute();
                    $migrate->close();
                }
            }

            // Redirect back to the referring page (without query string) or to index.php
            $redirect = 'index.php';
            if (!empty($_SERVER['HTTP_REFERER'])) {
                // remove any query string to avoid triggering popups like ?show=profile
                $ref = $_SERVER['HTTP_REFERER'];
                $parts = parse_url($ref);
                if (isset($parts['scheme']) && isset($parts['host'])) {
                    $redirect = $parts['path'];
                    // if referrer path is relative, try to use full ref
                    if (strpos($redirect, '/') !== 0) {
                        $redirect = '/' . ltrim($redirect, '/');
                    }
                    // build absolute path relative to current host
                    $redirect = $parts['scheme'] . '://' . $parts['host'] . $redirect;
                } else {
                    // fallback: use raw ref but strip query
                    $redirect = strtok($ref, '?');
                }
            }
            header("Location: $redirect");
            exit();
        } else {
            header("Location: index.php?error=wrong_password");
            exit();
        }
    } else {
        header("Location: index.php?error=not_found");
        exit();
    }
}
?>