<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5">
    <div class="card shadow-lg rounded-3">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">📋 Chi tiết đơn hàng #<?php echo $order->id; ?></h4>
        </div>
        <div class="card-body">
            <p><strong>👤 Họ tên:</strong> <?php echo htmlspecialchars($order->fullname); ?></p>
            <p><strong>📞 Số điện thoại:</strong> <?php echo htmlspecialchars($order->phone); ?></p>
            <p><strong>✉️ Email:</strong> <?php echo htmlspecialchars($order->email); ?></p>
            <p><strong>📍 Địa chỉ:</strong> <?php echo htmlspecialchars($order->address); ?></p>
            <p><strong>📝 Ghi chú:</strong> <?php echo nl2br(htmlspecialchars($order->note)); ?></p>
            <p><strong>🕓 Ngày đặt hàng:</strong> <?php echo date('d/m/Y H:i', strtotime($order->created_at)); ?></p>

            <?php if (!empty($order->image_path)): ?>
                <p><strong>🧾 Ảnh chuyển khoản:</strong></p>
                <img src="/webbanhang/<?php echo $order->image_path; ?>" alt="Ảnh chuyển khoản" class="img-fluid rounded" style="max-width: 300px;">
            <?php endif; ?>

            <hr>
            <h5 class="mb-2">🛒 Sản phẩm đã đặt:</h5>
            <?php
            $cart = json_decode($order->cart_data, true);
            if (!empty($cart)):
            ?>
                <ul class="list-group">
                    <?php foreach ($cart as $pid => $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?php echo htmlspecialchars($item['name']); ?>
                            <span class="badge badge-primary badge-pill">
                                SL: <?php echo $item['quantity']; ?> | 
                                Giá: <?php echo number_format($item['price'], 0, ',', '.'); ?> VND
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Không có sản phẩm.</p>
            <?php endif; ?>

            <a href="/webbanhang/CustomerOrder" class="btn btn-secondary mt-4">⬅ Quay lại danh sách</a>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
