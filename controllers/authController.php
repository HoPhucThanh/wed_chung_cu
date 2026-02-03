<?php
require_once __DIR__ . '/../config/db.php';

function auth_handle_login()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        include __DIR__ . '/../views/auth/login.php';
        return;
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? AND status = 1 LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        $pwMatches = false;
        // Accept hashed passwords or plaintext (fallback)
        if (!empty($user['password']) && password_verify($password, $user['password'])) {
            $pwMatches = true;
        } elseif ($password === $user['password']) {
            $pwMatches = true;
        }

        if ($pwMatches) {
            // tạo session
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'full_name' => $user['full_name'],
                'role' => $user['role']
            ];
            // chuyển hướng theo role
            header('Location: index.php');
            exit;
        }
    }

    if (!$user) {
        $error = 'Tài khoản không tồn tại hoặc đã bị khoá.';
    } else {
        $error = 'Tên đăng nhập hoặc mật khẩu không đúng.';
    }
    include __DIR__ . '/../views/auth/login.php';
}

function auth_logout()
{
    // session was started in the front controller (public/index.php)
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_unset();
        session_destroy();
    }
    header('Location: index.php?action=login');
    exit;
}
