<?php
require_once __DIR__ . '/../config/db.php';

function residents_index()
{
    $pdo = getDB();
    $stmt = $pdo->query('SELECT r.*, a.apartment_code FROM residents r LEFT JOIN apartments a ON r.apartment_id = a.id');
    $residents = $stmt->fetchAll();
    include __DIR__ . '/../views/staff/residents/index.php';
}

function residents_add()
{
    $pdo = getDB();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $full_name = $_POST['full_name'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $apartment_id = $_POST['apartment_id'] ?: null;
        $move_in_date = $_POST['move_in_date'];
        $status = $_POST['status'];
        $stmt = $pdo->prepare('INSERT INTO residents (full_name, phone, email, apartment_id, move_in_date, status) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$full_name, $phone, $email, $apartment_id, $move_in_date, $status]);
        header('Location: index.php?action=residents_index');
        exit;
    }
    $apartments = getDB()->query('SELECT id, apartment_code FROM apartments')->fetchAll();
    include __DIR__ . '/../views/staff/residents/add.php';
}

function residents_edit()
{
    $pdo = getDB();
    $id = $_GET['id'] ?? null;
    if (!$id) { header('Location: index.php?action=residents_index'); exit; }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $full_name = $_POST['full_name'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $apartment_id = $_POST['apartment_id'] ?: null;
        $move_in_date = $_POST['move_in_date'];
        $status = $_POST['status'];
        $stmt = $pdo->prepare('UPDATE residents SET full_name = ?, phone = ?, email = ?, apartment_id = ?, move_in_date = ?, status = ? WHERE id = ?');
        $stmt->execute([$full_name, $phone, $email, $apartment_id, $move_in_date, $status, $id]);
        header('Location: index.php?action=residents_index');
        exit;
    }
    $stmt = $pdo->prepare('SELECT * FROM residents WHERE id = ?');
    $stmt->execute([$id]);
    $resident = $stmt->fetch();
    $apartments = $pdo->query('SELECT id, apartment_code FROM apartments')->fetchAll();
    include __DIR__ . '/../views/staff/residents/edit.php';
}

function residents_delete()
{
    $pdo = getDB();
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $pdo->prepare('DELETE FROM residents WHERE id = ?');
        $stmt->execute([$id]);
    }
    header('Location: index.php?action=residents_index');
    exit;
}
