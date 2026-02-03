<?php
// Header partial - include at top of pages. Session must be started by front controller.
$isLogged = !empty($_SESSION['user']);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Chung cư Management</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" href="/chungcu-management/assets/img/favicon.png" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/chungcu-management/assets/css/main.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-pbV0iX1q7V2qJqQh6rXbYz6YbZ0Y1h3Q1F4R1YqYl1Qk1e2Qe0K3Qf1Qf1Qf1Qf1Qf1Qf1Qf1Qf1Qf1Qf1Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="/chungcu-management/public/index.php"><i class="fa-solid fa-building"></i>&nbsp;Chung cư Management</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if ($isLogged && $_SESSION['user']['role'] === 'staff'): ?>
          <li class="nav-item"><a class="nav-link" href="index.php?action=dashboard">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?action=apartments_index">Căn hộ</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?action=residents_index">Cư dân</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?action=fees_index">Phí</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?action=feedbacks_index">Phản ánh</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?action=notifications_index">Thông báo</a></li>
        <?php endif; ?>
        <?php if ($isLogged && $_SESSION['user']['role'] === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="index.php?action=admin_dashboard">Admin</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?action=system_users_index">Quản lý Staff</a></li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav">
        <?php if ($isLogged): ?>
          <li class="nav-item"><span class="navbar-text text-white me-3">Xin chào, <?=htmlspecialchars($_SESSION['user']['full_name'] ?? $_SESSION['user']['username'])?></span></li>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="index.php?action=logout">Đăng xuất</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="index.php?action=login">Đăng nhập</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container my-4">
