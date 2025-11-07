<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <h2>✏️ Sửa danh mục</h2>

    <form method="post" action="/webbanhang/Category/update">
        <input type="hidden" name="id" value="<?= $category['id'] ?>">

        <div class="mb-3">
            <label for="name" class="form-label">Tên danh mục</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($category['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Mô tả</label>
            <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($category['description']) ?></textarea>
        </div>
        <button class="btn btn-success">💾 Cập nhật</button>
        <a href="/webbanhang/Category" class="btn btn-secondary">⬅️ Quay lại</a>
    </form>
</div>
