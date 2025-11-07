<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <h2>🕵️ Chi tiết lịch sử truy cập: <?= htmlspecialchars($user['fullname']) ?></h2>

    <a href="index.php?controller=user&action=list" class="btn btn-secondary mb-3">⬅️ Quay lại</a>

    <?php if (empty($logs)): ?>
        <div class="alert alert-info">Không có lịch sử đăng nhập nào.</div>
    <?php else: ?>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>🕒 Thời gian</th>
                    <th>🌐 Địa chỉ IP</th>
                    <th>📌 Hành động</th>
                    <th>📝 Chi tiết</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= $log['time'] ?></td>
                    <td><?= $log['ip_address'] ?></td>
                    <td><?= htmlspecialchars($log['action'] ?? 'Đăng nhập') ?></td>
                    <td><?= htmlspecialchars($log['detail'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
