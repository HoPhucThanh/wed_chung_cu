<?php if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'staff') { header('Location: ../../public/index.php?action=login'); exit; } ?>
<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <h2 class="card-title"><i class="fa-solid fa-building-circle-check"></i>&nbsp;Danh sách căn hộ</h2>
        <a class="btn" href="index.php?action=apartments_add"><i class="fa-solid fa-plus"></i>&nbsp;Thêm căn hộ</a>
    </div>

    <div>
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Mã</th><th>Tầng</th><th>Diện tích</th><th>Trạng thái</th><th>Hành động</th></tr>
            </thead>
            <tbody>
            <?php foreach ($apartments as $a): ?>
                <tr>
                    <td><?=$a['id']?></td>
                    <td><?=htmlspecialchars($a['apartment_code'])?></td>
                    <td><?=$a['floor']?></td>
                    <td><?=$a['area']?></td>
                    <td><?=htmlspecialchars($a['status'])?></td>
                    <td>
                        <a class="btn btn-sm" href="index.php?action=apartments_edit&id=<?=$a['id']?>"><i class="fa-solid fa-pen"></i>&nbsp;Sửa</a>
                        <a class="btn btn-sm btn-outline-secondary" href="index.php?action=apartments_delete&id=<?=$a['id']?>" onclick="return confirm('Xóa?')"><i class="fa-solid fa-trash"></i>&nbsp;Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p style="margin-top:12px"><a class="btn btn-outline-secondary" href="index.php?action=dashboard"><i class="fa-solid fa-arrow-left"></i>&nbsp;Quay lại</a></p>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
