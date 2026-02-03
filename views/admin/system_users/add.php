<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card">
    <h2 class="card-title"><i class="fa-solid fa-user-plus"></i>&nbsp;Thêm tài khoản ban quản lý</h2>
    <form method="post" action="index.php?action=system_users_add" class="form-card">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Full name</label>
        <input type="text" name="full_name">

        <label>Email</label>
        <input type="email" name="email">

        <label>Role</label>
        <select name="role">
            <option value="staff">staff</option>
            <option value="admin">admin</option>
        </select>

        <label><input type="checkbox" name="status" checked> Hoạt động</label>

        <div style="margin-top:12px">
            <button class="btn" type="submit">Lưu</button>
            <a class="btn btn-outline-secondary" href="index.php?action=system_users_index" style="margin-left:8px">Quay lại</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
