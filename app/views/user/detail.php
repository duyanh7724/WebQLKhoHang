<h2>👤 Thông tin nhân viên</h2>
<ul>
    <li><strong>Tên đăng nhập:</strong> <?= htmlspecialchars($user['username']) ?></li>
    <li><strong>Họ tên:</strong> <?= htmlspecialchars($user['fullname']) ?></li>
    <li><strong>Vai trò:</strong> <?= htmlspecialchars($user['role']) ?></li>
</ul>

<hr>

<h3>🧾 Nhật ký truy cập chức năng</h3>
<table border="1" cellpadding="6">
    <thead>
        <tr style="background:#eee">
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
                <td><?= htmlspecialchars($log['action'] ?? 'Không rõ') ?></td>
                <td><?= htmlspecialchars($log['detail'] ?? '-') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<br>
<a href="index.php?controller=user&action=list" class="btn btn-secondary">⬅ Quay lại danh sách</a>
