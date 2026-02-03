<?php
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        header('Location: ../../public/index.php?action=login');
        exit;
}
include __DIR__ . '/../partials/header.php'; ?>

<div class="site-hero">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap">
            <div>
                <div class="hero-title"><i class="fa-solid fa-shield-halved"></i>&nbsp;Admin Dashboard</div>
                <div class="hero-sub">Xin chào, <?=htmlspecialchars($_SESSION['user']['full_name'])?> — quản trị hệ thống.</div>
            </div>
            <!--<div style="min-width:200px; text-align:right">
                <a class="btn btn-light" href="index.php?action=system_users_add"><i class="fa-solid fa-user-plus"></i>&nbsp;Thêm Staff</a>
            </div>-->
        </div>
    </div>
</div>

<div class="container mt-3">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Quản lý hệ thống</h4>
            <p class="small-muted">Sử dụng các chức năng bên dưới để quản lý tài khoản và cài đặt.</p>
            <div class="mt-3 d-flex gap-2">
                <a class="btn btn-primary" href="index.php?action=system_users_index">Quản lý tài khoản ban quản lý</a>
                <a class="btn btn-outline-secondary" href="index.php?action=logout">Đăng xuất</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
