<?php if (empty($_SESSION['user']) || $_SESSION['user']['role']!=='staff') { header('Location: ../../public/index.php?action=login'); exit; } ?>
<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="card-title"><i class="fa-solid fa-plus"></i>&nbsp;Thêm căn hộ</h4>
        <form method="post" action="index.php?action=apartments_add" class="row g-3 mt-2">
            <div class="col-12">
                <label class="form-label">Mã căn</label>
                <input class="form-control" type="text" name="apartment_code" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tầng</label>
                <input class="form-control" type="number" name="floor">
            </div>
            <div class="col-md-8">
                <label class="form-label">Diện tích (m²)</label>
                <input class="form-control" type="text" name="area">
            </div>
            <div class="col-md-6">
                <label class="form-label">Trạng thái</label>
                <select class="form-select" name="status">
                    <option value="Đang ở">Đang ở</option>
                    <option value="Trống">Trống</option>
                    <option value="Bảo trì">Bảo trì</option>
                </select>
            </div>
            <div class="col-12 mt-2">
                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-save"></i>&nbsp;Lưu</button>
                <a class="btn btn-outline-secondary ms-2" href="index.php?action=apartments_index">Quay lại</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
