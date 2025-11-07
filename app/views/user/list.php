<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">👨‍💼 Quản lý nhân viên</h2>
        <a href="index.php?controller=user&action=add" class="btn btn-success">
            ➕ Thêm nhân viên
        </a>
    </div>

    <!-- 📊 Tổng số nhân viên -->
    <p class="text-muted">Tổng số: <strong><?= count($users) ?></strong> nhân viên</p>

    <!-- 🔍 Form tìm kiếm -->
    <form method="get" class="bg-light p-3 rounded shadow-sm mb-4">
        <input type="hidden" name="controller" value="user">
        <input type="hidden" name="action" value="list">
        <div class="form-row align-items-center">
            <div class="col-md-10 mb-2">
                <input type="text" name="keyword" class="form-control" placeholder="🔍 Tìm theo họ tên hoặc tên đăng nhập..." value="<?= $_GET['keyword'] ?? '' ?>">
            </div>
            <div class="col-md-2 mb-2">
                <button class="btn btn-primary w-100">Tìm</button>
            </div>
        </div>
    </form>

    <!-- 📋 Bảng danh sách nhân viên -->
    <div class="table-responsive">
        <table class="table table-hover table-bordered text-center">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Tên đăng nhập</th>
                    <th>Vai trò</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= htmlspecialchars($user['fullname']) ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['role']) ?></td>
                        <td>
                            <a class="btn btn-sm btn-outline-warning" href="index.php?controller=user&action=edit&id=<?= $user['id'] ?>">✏️ Sửa</a>
                            <a class="btn btn-sm btn-outline-danger" href="index.php?controller=user&action=delete&id=<?= $user['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xoá nhân viên này?')">🗑️ Xoá</a>
                            <a class="btn btn-sm btn-outline-info" href="index.php?controller=user&action=log&id=<?= $user['id'] ?>">👁️ Chi tiết</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-muted text-center">🚫 Không có nhân viên nào được tìm thấy.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
