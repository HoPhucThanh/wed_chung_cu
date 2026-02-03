<?php
require_once __DIR__ . '/../config/db.php';

function apartments_index()
{
    $pdo = getDB();
    $stmt = $pdo->query('SELECT * FROM apartments');
    $apartments = $stmt->fetchAll();
    include __DIR__ . '/../views/staff/apartments/index.php';
}

function apartments_add()
{
    $pdo = getDB();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $code = $_POST['apartment_code'];
        $floor = $_POST['floor'];
        $area = $_POST['area'];
        $status = $_POST['status'];
        $stmt = $pdo->prepare('INSERT INTO apartments (apartment_code, floor, area, status, created_at) VALUES (?, ?, ?, ?, NOW())');
        $stmt->execute([$code, $floor, $area, $status]);
        header('Location: index.php?action=apartments_index');
        exit;
    }
    include __DIR__ . '/../views/staff/apartments/add.php';
}

function apartments_edit()
{
    $pdo = getDB();
    $id = $_GET['id'] ?? null;
    if (!$id) { header('Location: index.php?action=apartments_index'); exit; }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $code = $_POST['apartment_code'];
        $floor = $_POST['floor'];
        $area = $_POST['area'];
        $status = $_POST['status'];
        $stmt = $pdo->prepare('UPDATE apartments SET apartment_code = ?, floor = ?, area = ?, status = ? WHERE id = ?');
        $stmt->execute([$code, $floor, $area, $status, $id]);
        header('Location: index.php?action=apartments_index');
        exit;
    }

    $stmt = $pdo->prepare('SELECT * FROM apartments WHERE id = ?');
    $stmt->execute([$id]);
    $apartment = $stmt->fetch();
    include __DIR__ . '/../views/staff/apartments/edit.php';
}

function apartments_delete()
{
    $pdo = getDB();
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $pdo->prepare('DELETE FROM apartments WHERE id = ?');
        $stmt->execute([$id]);
    }
    header('Location: index.php?action=apartments_index');
    exit;
}
