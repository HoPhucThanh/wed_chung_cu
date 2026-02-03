<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="card-title"><i class="fa-solid fa-plus"></i>&nbsp;Thêm thông báo</h4>
        <form method="post" action="index.php?action=notifications_add" class="mt-3">
            <div class="mb-3">
                <label class="form-label">Tiêu đề</label>
                <input class="form-control" type="text" name="title" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nội dung</label>
                <textarea class="form-control" name="content" rows="6"></textarea>
            </div>
            <div>
                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-save"></i>&nbsp;Lưu</button>
                <a class="btn btn-outline-secondary ms-2" href="index.php?action=notifications_index">Quay lại</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
