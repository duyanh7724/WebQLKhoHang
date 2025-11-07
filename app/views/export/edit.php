<?php include_once __DIR__ . '/../shares/header.php'; ?>
<div class="container mt-4">
    <h2>📦 Sửa phiếu xuất #<?= $order->id ?></h2>
    <form method="POST" action="/webbanhang/Export/update">
        <input type="hidden" name="id" value="<?= $order->id ?>">
        <div class="form-group">
            <label>Họ tên</label>
            <input type="text" name="fullname" class="form-control" value="<?= $order->fullname ?>" required>
        </div>
        <div class="form-group">
            <label>SĐT</label>
            <input type="text" name="phone" class="form-control" value="<?= $order->phone ?>" required>
        </div>
        <div class="form-group">
            <label>Địa chỉ</label>
            <input type="text" name="address" class="form-control" value="<?= $order->address ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="/webbanhang/Export" class="btn btn-secondary">Hủy</a>
    </form>
</div>
<?php include_once __DIR__ . '/../shares/footer.php'; ?>