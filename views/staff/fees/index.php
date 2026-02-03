<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <h2 class="card-title"><i class="fa-solid fa-file-invoice-dollar"></i>&nbsp;Danh sách phí</h2>
        <a class="btn" href="index.php?action=fees_add"><i class="fa-solid fa-plus"></i>&nbsp;Thêm phí</a>
    </div>

    <div>
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Căn hộ</th><th>Loại</th><th>Số tiền</th><th>Tháng</th><th>Trạng thái</th><th>Hành động</th></tr>
            </thead>
            <tbody>
            <?php foreach ($fees as $f): ?>
                <tr>
                    <td><?=$f['id']?></td>
                    <td><?=htmlspecialchars($f['apartment_code'])?></td>
                    <td><?=htmlspecialchars($f['fee_type'])?></td>
                    <td><?=htmlspecialchars($f['amount'])?></td>
                    <td><?=htmlspecialchars($f['month'])?></td>
                    <td><?=htmlspecialchars($f['status'])?></td>
                    <td>
                        <a class="btn btn-sm" href="index.php?action=fees_edit&id=<?=$f['id']?>"><i class="fa-solid fa-pen"></i>&nbsp;Cập nhật</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p style="margin-top:12px"><a class="btn btn-outline-secondary" href="index.php?action=dashboard"><i class="fa-solid fa-arrow-left"></i>&nbsp;Quay lại</a></p>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
