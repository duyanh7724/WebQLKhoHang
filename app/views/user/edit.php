<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <h2>✏️ Cập nhật thông tin nhân viên</h2>
    <form method="post" action="index.php?controller=user&action=update">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">

        <div class="mb-3">
            <label>Họ tên</label>
            <input type="text" name="fullname" class="form-control" value="<?= $user['fullname'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Mật khẩu mới</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-success">💾 Lưu</button>
    </form>
</div>
