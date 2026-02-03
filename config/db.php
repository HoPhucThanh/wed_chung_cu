<?php
// Database configuration - chỉnh sửa nếu cần
$DB_HOST = '127.0.0.1';
$DB_NAME = 'chungcu_management';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // Nếu kết nối thất bại, hiển thị thông báo đơn giản
    die('Database connection failed: ' . $e->getMessage());
}

// Helper để lấy PDO toàn cục
function getDB()
{
    global $pdo;
    return $pdo;
}
