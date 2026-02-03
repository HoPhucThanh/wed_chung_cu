<?php
require_once __DIR__ . '/../config/db.php';

function admin_dashboard()
{
    include __DIR__ . '/../views/admin/admindashboard.php';
}

function system_users_index()
{
    $pdo = getDB();
    $stmt = $pdo->query('SELECT id, username, full_name, email, role, status, created_at FROM users');
    $users = $stmt->fetchAll();
    include __DIR__ . '/../views/admin/system_users/index.php';
}

function system_users_add()
{
    $pdo = getDB();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $role = $_POST['role'] ?? 'staff';
        $status = isset($_POST['status']) ? 1 : 0;

        $stmt = $pdo->prepare('INSERT INTO users (username, password, full_name, email, role, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$username, $password, $full_name, $email, $role, $status]);
        header('Location: index.php?action=system_users_index');
        exit;
    }

    include __DIR__ . '/../views/admin/system_users/add.php';
}

function system_users_edit()
{
    $pdo = getDB();
    $id = $_GET['id'] ?? null;
    if (!$id) {
        header('Location: index.php?action=system_users_index');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $role = $_POST['role'] ?? 'staff';
        $status = isset($_POST['status']) ? 1 : 0;

        $stmt = $pdo->prepare('UPDATE users SET full_name = ?, email = ?, role = ?, status = ? WHERE id = ?');
        $stmt->execute([$full_name, $email, $role, $status, $id]);
        header('Location: index.php?action=system_users_index');
        exit;
    }

    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    include __DIR__ . '/../views/admin/system_users/edit.php';
}

function system_users_delete()
{
    $pdo = getDB();
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
    }
    header('Location: index.php?action=system_users_index');
    exit;
}
