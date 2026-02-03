<?php
require_once __DIR__ . '/../config/db.php';

function fees_index()
{
    $pdo = getDB();
    $stmt = $pdo->query('SELECT f.*, a.apartment_code FROM fees f LEFT JOIN apartments a ON f.apartment_id = a.id');
    $fees = $stmt->fetchAll();
    include __DIR__ . '/../views/staff/fees/index.php';
}

function fees_add()
{
    $pdo = getDB();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $apartment_id = $_POST['apartment_id'] ?: null;
        $fee_type = $_POST['fee_type'];
        $amount = $_POST['amount'];
        $month = $_POST['month'];
        $status = $_POST['status'];
        $stmt = $pdo->prepare('INSERT INTO fees (apartment_id, fee_type, amount, month, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$apartment_id, $fee_type, $amount, $month, $status]);
        header('Location: index.php?action=fees_index');
        exit;
    }
    $apartments = getDB()->query('SELECT id, apartment_code FROM apartments')->fetchAll();
    include __DIR__ . '/../views/staff/fees/add.php';
}

function fees_edit()
{
    $pdo = getDB();
    $id = $_GET['id'] ?? null;
    if (!$id) { header('Location: index.php?action=fees_index'); exit; }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $status = $_POST['status'];
        $stmt = $pdo->prepare('UPDATE fees SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        header('Location: index.php?action=fees_index');
        exit;
    }
    $stmt = $pdo->prepare('SELECT * FROM fees WHERE id = ?');
    $stmt->execute([$id]);
    $fee = $stmt->fetch();
    include __DIR__ . '/../views/staff/fees/edit.php';
}
