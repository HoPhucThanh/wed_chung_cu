<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="card-title"><i class="fa-solid fa-plus"></i>&nbsp;Thêm khoản phí</h4>
        <form method="post" action="index.php?action=fees_add" class="row g-3 mt-2">
            <div class="col-md-6">
                <label class="form-label">Căn hộ</label>
                <select class="form-select" name="apartment_id">
                    <option value="">--Chọn--</option>
                    <?php foreach ($apartments as $a): ?>
                        <option value="<?=$a['id']?>"><?=htmlspecialchars($a['apartment_code'])?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Loại phí</label>
                <input class="form-control" type="text" name="fee_type">
            </div>
            <div class="col-md-4">
                <label class="form-label">Số tiền</label>
                <input class="form-control" type="number" name="amount" step="0.01">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tháng (YYYY-MM)</label>
                <input class="form-control" type="text" name="month" placeholder="2026-01">
            </div>
            <div class="col-md-4">
                <label class="form-label">Trạng thái</label>
                <select class="form-select" name="status">
                    <option value="chưa">chưa</option>
                    <option value="đã">đã</option>
                    <option value="trễ">trễ</option>
                </select>
            </div>
            <div class="col-12 mt-2">
                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-save"></i>&nbsp;Lưu</button>
                <a class="btn btn-outline-secondary ms-2" href="index.php?action=fees_index">Quay lại</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
