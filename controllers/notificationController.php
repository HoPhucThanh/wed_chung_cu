<?php
require_once __DIR__ . '/../config/db.php';

function notifications_index()
{
    $pdo = getDB();
    $stmt = $pdo->query('SELECT n.*, u.full_name as creator FROM notifications n LEFT JOIN users u ON n.created_by = u.id ORDER BY n.created_at DESC');
    $notifications = $stmt->fetchAll();
    include __DIR__ . '/../views/staff/notifications/index.php';
}

function notifications_add()
{
    $pdo = getDB();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $created_by = $_SESSION['user']['id'] ?? null;
        $stmt = $pdo->prepare('INSERT INTO notifications (title, content, created_by, created_at) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$title, $content, $created_by]);
        header('Location: index.php?action=notifications_index');
        exit;
    }
    include __DIR__ . '/../views/staff/notifications/add.php';
}
