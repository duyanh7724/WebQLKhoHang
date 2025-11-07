<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5">
    <div class="card shadow-lg rounded-3">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">✏️ Chỉnh sửa đơn hàng #<?php echo $order->id; ?></h4>
        </div>
        <div class="card-body">
            <form method="POST" action="/webbanhang/CustomerOrder/update">
                <input type="hidden" name="id" value="<?php echo $order->id; ?>">

                <div class="form-group mb-3">
                    <label>👤 Họ tên khách hàng:</label>
                    <input type="text" name="fullname" class="form-control" required
                           value="<?php echo htmlspecialchars($order->fullname); ?>">
                </div>

                <div class="form-group mb-3">
                    <label>📞 Số điện thoại:</label>
                    <input type="text" name="phone" class="form-control" required
                           value="<?php echo htmlspecialchars($order->phone); ?>">
                </div>

                <div class="form-group mb-3">
                    <label>✉️ Email:</label>
                    <input type="email" name="email" class="form-control"
                           value="<?php echo htmlspecialchars($order->email); ?>">
                </div>

                <div class="form-group mb-3">
                    <label>📍 Địa chỉ:</label>
                    <input type="text" name="address" class="form-control" required
                           value="<?php echo htmlspecialchars($order->address); ?>">
                </div>

                <div class="form-group mb-4">
                    <label>📝 Ghi chú:</label>
                    <textarea name="note" class="form-control" rows="3"><?php echo htmlspecialchars($order->note); ?></textarea>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">💾 Lưu thay đổi</button>
                    <a href="/webbanhang/CustomerOrder" class="btn btn-secondary">⬅ Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
