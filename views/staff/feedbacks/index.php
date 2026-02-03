<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <h2 class="card-title"><i class="fa-solid fa-comment-dots"></i>&nbsp;Danh sách phản ánh</h2>
    </div>

    <div>
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Người phản ánh</th><th>Căn hộ</th><th>Nội dung</th><th>Trạng thái</th><th>Ngày</th><th>Hành động</th></tr>
            </thead>
            <tbody>
            <?php foreach ($feedbacks as $f): ?>
                <tr>
                    <td><?=$f['id']?></td>
                    <td><?=htmlspecialchars($f['resident_name'])?></td>
                    <td><?=htmlspecialchars($f['apartment_code'])?></td>
                    <td><?=nl2br(htmlspecialchars($f['content']))?></td>
                    <td><?=htmlspecialchars($f['status'])?></td>
                    <td><?=htmlspecialchars($f['created_at'])?></td>
                    <td><a class="btn btn-sm" href="index.php?action=feedbacks_update&id=<?=$f['id']?>"><i class="fa-solid fa-check-to-slot"></i>&nbsp;Xử lý</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p style="margin-top:12px"><a class="btn btn-outline-secondary" href="index.php?action=dashboard"><i class="fa-solid fa-arrow-left"></i>&nbsp;Quay lại</a></p>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
