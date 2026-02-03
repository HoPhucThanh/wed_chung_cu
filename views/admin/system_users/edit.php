<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card">
    <h2 class="card-title"><i class="fa-solid fa-pen"></i>&nbsp;Sửa tài khoản</h2>
    <form method="post" action="index.php?action=system_users_edit&id=<?=$user['id']?>" class="form-card">
        <label>Username</label>
        <input type="text" value="<?=htmlspecialchars($user['username'])?>" disabled>

        <label>Full name</label>
        <input type="text" name="full_name" value="<?=htmlspecialchars($user['full_name'])?>">

        <label>Email</label>
        <input type="email" name="email" value="<?=htmlspecialchars($user['email'])?>">

        <label>Role</label>
        <select name="role">
            <option value="staff" <?= $user['role']=='staff' ? 'selected' : ''?>>staff</option>
            <option value="admin" <?= $user['role']=='admin' ? 'selected' : ''?>>admin</option>
        </select>

        <label><input type="checkbox" name="status" <?= $user['status'] ? 'checked' : ''?>> Hoạt động</label>

        <div style="margin-top:12px">
            <button class="btn" type="submit">Lưu</button>
            <a class="btn btn-outline-secondary" href="index.php?action=system_users_index" style="margin-left:8px">Quay lại</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
