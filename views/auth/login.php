<?php
// $error may be set by controller
?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex align-items-center justify-content-center" style="min-height:60vh;">
    <div class="card shadow-sm p-3" style="width:380px;">
        <div class="card-body">
            <h4 class="card-title mb-3">Đăng nhập hệ thống</h4>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
            <?php endif; ?>
            <form method="post" action="index.php?action=login">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input class="form-control" type="text" name="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input class="form-control" type="password" name="password" required>
                </div>
                <div class="d-grid">
                    <button class="btn btn-primary">Đăng nhập</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
