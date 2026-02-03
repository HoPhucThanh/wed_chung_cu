<?php
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'staff') { header('Location: ../public/index.php?action=login'); exit; }
include __DIR__ . '/../partials/header.php';
?>

<div class="site-hero">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap">
            <div>
                <div class="hero-title"><i class="fa-solid fa-building-circle-check"></i>&nbsp;Dashboard - Ban quản lý</div>
                <div class="hero-sub">Xin chào, <?=htmlspecialchars($_SESSION['user']['full_name'])?> — quản lý tòa nhà và cư dân dễ dàng.</div>
            </div>
            <!--<div style="min-width:200px; text-align:right">
                <a class="btn btn-light" href="index.php?action=apartments_add"><i class="fa-solid fa-plus"></i>&nbsp;Thêm căn hộ</a>
            </div>-->
        </div>
    </div>
</div>

<div class="container">
    <div class="dashboard-grid">
        <div class="dashboard-stat stat-accent-1">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="small-muted">Tổng căn hộ</div>
                    <div class="stat-value"><?=isset($stats['apartments']) ? $stats['apartments'] : '—'?></div>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-building fa-2x"></i></div>
            </div>
        </div>

        <div class="dashboard-stat stat-accent-2">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="small-muted">Cư dân</div>
                    <div class="stat-value"><?=isset($stats['residents']) ? $stats['residents'] : '—'?></div>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-people-roof fa-2x"></i></div>
            </div>
        </div>

        <div class="dashboard-stat stat-accent-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="small-muted">Phí đến hạn</div>
                    <div class="stat-value"><?=isset($stats['due_fees']) ? $stats['due_fees'] : '—'?></div>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-file-invoice-dollar fa-2x"></i></div>
            </div>
        </div>
    </div>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
