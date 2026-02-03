<?php
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header('Location: ../../public/index.php?action=login'); exit; }
?>
<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <h2 class="card-title"><i class="fa-solid fa-users"></i>&nbsp;Danh sách tài khoản ban quản lý</h2>
        <a class="btn" href="index.php?action=system_users_add"><i class="fa-solid fa-user-plus"></i>&nbsp;Thêm mới</a>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Username</th><th>Họ tên</th><th>Email</th><th>Role</th><th>Trạng thái</th><th>Hành động</th></tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?=$u['id']?></td>
                    <td><?=htmlspecialchars($u['username'])?></td>
                    <td><?=htmlspecialchars($u['full_name'])?></td>
                    <td><?=htmlspecialchars($u['email'])?></td>
                    <td><?=htmlspecialchars($u['role'])?></td>
                    <td><?=$u['status']? 'Hoạt động' : 'Khoá'?></td>
                    <td>
                        <a class="btn btn-sm" href="index.php?action=system_users_edit&id=<?=$u['id']?>"><i class="fa-solid fa-pen"></i>&nbsp;Sửa</a>
                        <a class="btn btn-sm btn-outline-secondary" href="index.php?action=system_users_delete&id=<?=$u['id']?>" onclick="return confirm('Xóa?')"><i class="fa-solid fa-trash"></i>&nbsp;Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p style="margin-top:12px"><a class="btn btn-outline-secondary" href="index.php?action=admin_dashboard"><i class="fa-solid fa-arrow-left"></i>&nbsp;Quay lại</a></p>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
