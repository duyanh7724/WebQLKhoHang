<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <h2>➕ Thêm danh mục mới</h2>

    <form method="post" action="/webbanhang/Category/save">
        <div class="mb-3">
            <label for="name" class="form-label">Tên danh mục</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Mô tả</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
        <button class="btn btn-success">💾 Lưu</button>
        <a href="/webbanhang/Category" class="btn btn-secondary">⬅️ Quay lại</a>
    </form>
</div>
