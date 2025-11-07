<?php include 'app/views/shares/header.php'; ?>

<style>
    .cart-container {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
    }

    .cart-item {
        flex: 0 0 calc(25% - 16px);
        border: 1px solid #dee2e6;
        padding: 12px;
        border-radius: 12px;
        background-color: #ffffff;
        box-shadow: 0 0 8px rgba(0,0,0,0.03);
        transition: all 0.3s;
    }

    .cart-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
    }

    .cart-item img {
        width: 100%;
        height: 180px;
        object-fit: contain;
        margin-bottom: 10px;
        border-radius: 8px;
        background: #f9f9f9;
    }

    .order-form {
        margin-top: 40px;
        background: #ffffff;
        padding: 30px;
        border-radius: 16px;
        border: 1px solid #ced4da;
        box-shadow: 0 0 10px rgba(0,0,0,0.06);
    }

    .order-form img.qr-option {
        width: 220px;
        height: 220px;
        border-radius: 16px;
        margin: 10px;
        border: 2px solid #ddd;
        object-fit: cover;
    }

    .order-form .form-group {
        margin-bottom: 15px;
    }

    .btn-action {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 15px;
    }

    @media (max-width: 992px) {
        .cart-item {
            flex: 0 0 calc(50% - 16px);
        }
    }

    @media (max-width: 576px) {
        .cart-item {
            flex: 0 0 100%;
        }

        .order-form img.qr-option {
            width: 150px;
            height: 150px;
        }
    }
</style>

<h2 class="mb-4">📦 Giỏ hàng của bạn</h2>

<?php if (!empty($cart)): ?>
    <div class="cart-container">
        <?php foreach ($cart as $id => $item): ?>
            <div class="cart-item">
                <h6 class="text-center mb-2"><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></h6>
                <?php if ($item['image']): ?>
                    <img src="/webbanhang/<?php echo $item['image']; ?>" alt="Hình sản phẩm">
                <?php endif; ?>
                <p class="text-center text-muted mb-2">Giá: <strong><?php echo number_format($item['price'], 0, ',', '.'); ?> VND</strong></p>

                <!-- Form cập nhật số lượng -->
                <form method="POST" action="/webbanhang/Cart/update/<?php echo $id; ?>" class="text-center">
                    <label for="quantity_<?php echo $id; ?>">Số lượng:</label>
                    <input type="number" id="quantity_<?php echo $id; ?>" name="quantity"
                           value="<?php echo htmlspecialchars($item['quantity'], ENT_QUOTES, 'UTF-8'); ?>"
                           min="1" class="form-control text-center w-75 mx-auto mb-2">
                    <button type="submit" class="btn btn-sm btn-primary">Cập nhật</button>
                </form>

                <div class="text-center mt-2">
                    <a href="/webbanhang/Cart/remove/<?php echo $id; ?>" class="btn btn-sm btn-outline-danger">Xóa</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="btn-action">
        <a href="/webbanhang/Product" class="btn btn-secondary">🛒 Tiếp tục mua sắm</a>
        <a href="/webbanhang/Cart/clear" class="btn btn-danger">🗑 Xóa toàn bộ</a>
        <a href="/webbanhang/Product/checkout" class="btn btn-success">📤 Xuất Hàng</a>
        <button class="btn btn-primary" onclick="document.getElementById('orderForm').style.display='block';">📝 Đặt hàng</button>
    </div>

    <!-- FORM ĐẶT HÀNG -->
    <div id="orderForm" class="order-form mt-4" style="display: none;">
        <h4 class="text-center mb-4">Thông tin đặt hàng</h4>
        <form action="/webbanhang/Product/confirmOrder" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Họ tên khách hàng:</label>
                    <input type="text" name="fullname" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Số điện thoại:</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Email:</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="col-md-6 form-group">
                    <label>Địa chỉ:</label>
                    <input type="text" name="address" class="form-control" required>
                </div>
                <div class="col-md-12 form-group">
                    <label>Ghi chú:</label>
                    <textarea name="note" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-12 form-group">
                    <label>Ảnh chuyển khoản:</label>
                    <input type="file" name="payment_image" accept="image/*" class="form-control">
                </div>
            </div>

            <h5 class="text-center mt-4">🔍 Quét mã QR để chuyển khoản:</h5>
            <div class="d-flex justify-content-center align-items-center flex-wrap">
                <div class="text-center mx-3">
                    <p><strong>Techcombank</strong></p>
                    <img src="/webbanhang/public/images/tech.jpg" class="qr-option" alt="QR Techcombank">
                </div>
                <div class="text-center mx-3">
                    <p><strong>Momo</strong></p>
                    <img src="/webbanhang/public/images/momo.jpg" class="qr-option" alt="QR Momo">
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success px-4 py-2">✅ Xác nhận đặt hàng</button>
            </div>
        </form>
    </div>
<?php else: ?>
    <p class="mt-4 text-muted">Hiện tại giỏ hàng của bạn đang trống.</p>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
