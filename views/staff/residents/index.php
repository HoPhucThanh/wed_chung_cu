<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <h2 class="card-title"><i class="fa-solid fa-people-roof"></i>&nbsp;Danh sách cư dân</h2>
        <a class="btn" href="index.php?action=residents_add"><i class="fa-solid fa-user-plus"></i>&nbsp;Thêm cư dân</a>
    </div>

    <div>
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Họ tên</th><th>Phone</th><th>Email</th><th>Căn hộ</th><th>Ngày vào</th><th>Trạng thái</th><th>Hành động</th></tr>
            </thead>
            <tbody>
            <?php foreach ($residents as $r): ?>
                <tr>
                    <td><?=$r['id']?></td>
                    <td><?=htmlspecialchars($r['full_name'])?></td>
                    <td><?=htmlspecialchars($r['phone'])?></td>
                    <td><?=htmlspecialchars($r['email'])?></td>
                    <td><?=htmlspecialchars($r['apartment_code'])?></td>
                    <td><?=htmlspecialchars($r['move_in_date'])?></td>
                    <td><?=htmlspecialchars($r['status'])?></td>
                    <td>
                        <a class="btn btn-sm" href="index.php?action=residents_edit&id=<?=$r['id']?>"><i class="fa-solid fa-pen"></i>&nbsp;Sửa</a>
                        <a class="btn btn-sm btn-outline-secondary" href="index.php?action=residents_delete&id=<?=$r['id']?>" onclick="return confirm('Xóa?')"><i class="fa-solid fa-trash"></i>&nbsp;Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p style="margin-top:12px"><a class="btn btn-outline-secondary" href="index.php?action=dashboard"><i class="fa-solid fa-arrow-left"></i>&nbsp;Quay lại</a></p>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
