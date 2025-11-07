<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">📂 Danh sách danh mục hàng</h2>
        <a href="/webbanhang/Category/add" class="btn btn-primary">
            ➕ Thêm danh mục
        </a>
    </div>

    <!-- 📊 Tổng số danh mục -->
    <div class="alert alert-info">
        <strong>📌 Tổng số danh mục:</strong> <?= count($categories) ?>
    </div>

    <!-- 📋 Bảng danh sách danh mục -->
    <div class="table-responsive">
        <table class="table table-hover table-bordered text-center">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Tên danh mục</th>
                    <th>Mô tả</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?= $cat['id'] ?></td>
                        <td><?= htmlspecialchars($cat['name']) ?></td>
                        <td><?= htmlspecialchars($cat['description']) ?></td>
                        <td>
                            <a class="btn btn-sm btn-outline-warning" href="/webbanhang/Category/edit&id=<?= $cat['id'] ?>">✏️ Sửa</a>
                            <a class="btn btn-sm btn-outline-danger" href="/webbanhang/Category/delete&id=<?= $cat['id'] ?>" onclick="return confirm('Xác nhận xoá danh mục này?')">🗑️ Xoá</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-muted">🚫 Không có danh mục nào.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
