<?php if (empty($_SESSION['user']) || $_SESSION['user']['role']!=='staff') { header('Location: ../../public/index.php?action=login'); exit; } ?>
<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="card-title"><i class="fa-solid fa-pen"></i>&nbsp;Cập nhật phí</h4>
        <form method="post" action="index.php?action=fees_edit&id=<?=$fee['id']?>" class="mt-3">
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Loại</label>
                <div class="col-sm-9">
                    <input class="form-control" type="text" value="<?=htmlspecialchars($fee['fee_type'])?>" disabled>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Số tiền</label>
                <div class="col-sm-9">
                    <input class="form-control" type="text" value="<?=htmlspecialchars($fee['amount'])?>" disabled>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Tháng</label>
                <div class="col-sm-9">
                    <input class="form-control" type="text" value="<?=htmlspecialchars($fee['month'])?>" disabled>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Trạng thái</label>
                <div class="col-sm-9">
                    <select class="form-select" name="status">
                        <option value="chưa" <?=($fee['status']==='chưa')?'selected':''?>>chưa</option>
                        <option value="đã">đã</option>
                        <option value="trễ" <?=($fee['status']==='trễ')?'selected':''?>>trễ</option>
                    </select>
                </div>
            </div>
            <div class="mt-2">
                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-save"></i>&nbsp;Lưu</button>
                <a class="btn btn-outline-secondary ms-2" href="index.php?action=fees_index">Quay lại</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
