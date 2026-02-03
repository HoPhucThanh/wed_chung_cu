<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="card-title"><i class="fa-solid fa-user-plus"></i>&nbsp;Thêm cư dân</h4>
        <form method="post" action="index.php?action=residents_add" class="row g-3 mt-2">
            <div class="col-md-6">
                <label class="form-label">Họ tên</label>
                <input class="form-control" type="text" name="full_name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input class="form-control" type="text" name="phone">
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email">
            </div>
            <div class="col-md-6">
                <label class="form-label">Căn hộ</label>
                <select class="form-select" name="apartment_id">
                    <option value="">--Chọn--</option>
                    <?php foreach ($apartments as $a): ?>
                        <option value="<?=$a['id']?>"><?=htmlspecialchars($a['apartment_code'])?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Ngày vào</label>
                <input class="form-control" type="date" name="move_in_date">
            </div>
            <div class="col-md-4">
                <label class="form-label">Trạng thái</label>
                <select class="form-select" name="status">
                    <option value="Đang ở">Đang ở</option>
                    <option value="Tạm vắng">Tạm vắng</option>
                    <option value="Chuyển đi">Chuyển đi</option>
                </select>
            </div>
            <div class="col-12 mt-2">
                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-save"></i>&nbsp;Lưu</button>
                <a class="btn btn-outline-secondary ms-2" href="index.php?action=residents_index">Quay lại</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
