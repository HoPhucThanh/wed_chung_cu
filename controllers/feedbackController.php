<?php
require_once __DIR__ . '/../config/db.php';

function feedbacks_index()
{
    $pdo = getDB();
    $stmt = $pdo->query('SELECT f.*, a.apartment_code FROM feedbacks f LEFT JOIN apartments a ON f.apartment_id = a.id');
    $feedbacks = $stmt->fetchAll();
    include __DIR__ . '/../views/staff/feedbacks/index.php';
}

function feedbacks_update()
{
    $pdo = getDB();
    $id = $_GET['id'] ?? null;
    if (!$id) { header('Location: index.php?action=feedbacks_index'); exit; }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $status = $_POST['status'];
        $note = $_POST['note'];
        $stmt = $pdo->prepare('UPDATE feedbacks SET status = ?, content = CONCAT(content, "\n\n[NOTE]: ", ?) WHERE id = ?');
        $stmt->execute([$status, $note, $id]);
        header('Location: index.php?action=feedbacks_index');
        exit;
    }
    $stmt = $pdo->prepare('SELECT * FROM feedbacks WHERE id = ?');
    $stmt->execute([$id]);
    $fb = $stmt->fetch();
    include __DIR__ . '/../views/staff/feedbacks/update.php';
}
