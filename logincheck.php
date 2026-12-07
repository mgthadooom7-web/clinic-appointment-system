<?php
session_start();
include('c.php'); // Database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $redirect = $_POST['redirect'] ?? 'home1.php';
    if (!is_string($redirect) || !preg_match('/^[A-Za-z0-9_?=&.\\/-]+$/', $redirect) || str_contains($redirect, '://')) {
        $redirect = 'home1.php';
    }

    if ($email === '' || $password === '') {
        $_SESSION['login_error'] = 'Email and password are required.';
        header('Location: form.php');
        exit();
    }

    // The imported users table uses generic column names (COL 1 to COL 5).
    $query = "SELECT `COL 1` AS id, `COL 4` AS password
              FROM users
              WHERE `COL 3` = ?";
    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) {
        $_SESSION['login_error'] = 'Unable to process your login right now. Please try again.';
        header('Location: form.php');
        exit();
    }
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        // User exists, verify password
        mysqli_stmt_bind_result($stmt, $user_id, $hashed_password);
        mysqli_stmt_fetch($stmt);

        if (password_verify($password, $hashed_password)) {
            // Password correct -> Login success
            $_SESSION['user_id'] = $user_id;
            $_SESSION['email'] = $email;
            header('Location: ' . $redirect);
            exit();
        } else {
            // Wrong password
            $_SESSION['login_error'] = 'Invalid email or password.';
            header('Location: form.php');
            exit();
        }
    } else {
        // User not found
        $_SESSION['login_error'] = 'No account was found for that email. Please register first.';
        header('Location: form.php');
        exit();
    }

    mysqli_stmt_close($stmt);
}
?>
