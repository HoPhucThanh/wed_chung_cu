<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card">
    <h2 class="card-title"><i class="fa-solid fa-tools"></i>&nbsp;Xử lý phản ánh</h2>
    <div class="card-body">
        <p><strong>Người phản ánh:</strong> <?=htmlspecialchars($fb['resident_name'])?></p>
        <p><strong>Nội dung:</strong><br><?=nl2br(htmlspecialchars($fb['content']))?></p>
        <form method="post" action="index.php?action=feedbacks_update&id=<?=$fb['id']?>" class="form-card">
            <label>Trạng thái</label>
            <select name="status">
                <option value="chờ" <?= $fb['status']=='chờ' ? 'selected':''?>>chờ</option>
                <option value="đã xử lý" <?= $fb['status']=='đã xử lý' ? 'selected':''?>>đã xử lý</option>
            </select>

            <label>Ghi chú xử lý</label>
            <textarea name="note" rows="5"></textarea>

            <div style="margin-top:12px">
                <button class="btn" type="submit">Lưu</button>
                <a class="btn btn-outline-secondary" href="index.php?action=feedbacks_index" style="margin-left:8px">Quay lại</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
