<?php if (empty($_SESSION['user']) || $_SESSION['user']['role']!=='staff') { header('Location: ../../public/index.php?action=login'); exit; } ?>
<?php include __DIR__ . '/../../partials/header.php'; ?>

<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <h2 class="card-title"><i class="fa-solid fa-bell"></i>&nbsp;Danh sách thông báo</h2>
        <a class="btn" href="index.php?action=notifications_add"><i class="fa-solid fa-plus"></i>&nbsp;Thêm thông báo</a>
    </div>

    <div>
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Tiêu đề</th><th>Nội dung</th><th>Người tạo</th><th>Ngày</th></tr>
            </thead>
            <tbody>
            <?php foreach ($notifications as $n): ?>
                <tr>
                    <td><?=$n['id']?></td>
                    <td><?=htmlspecialchars($n['title'])?></td>
                    <td><?=nl2br(htmlspecialchars($n['content']))?></td>
                    <td><?=htmlspecialchars($n['creator'])?></td>
                    <td><?=htmlspecialchars($n['created_at'])?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p style="margin-top:12px"><a class="btn btn-outline-secondary" href="index.php?action=dashboard"><i class="fa-solid fa-arrow-left"></i>&nbsp;Quay lại</a></p>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
