<?php include 'app/views/shares/header.php'; ?>

<h1>Thanh toán</h1>
<style>
    label {
        color: red; /* Tô đỏ toàn bộ label */
        font-weight: bold; /* In đậm */
    }
</style>
<?php
$cart = $_SESSION['cart'] ?? []; // Lấy giỏ hàng từ session
$totalAmount = 0; // Biến lưu tổng tiền đơn hàng

if (empty($cart)) {
    echo '<p class="alert alert-warning">Giỏ hàng của bạn đang trống. Vui lòng thêm sản phẩm trước khi thanh toán.</p>';
    echo '<a href="/webbanhang/Product" class="btn btn-primary">Tiếp tục mua sắm</a>';
} else {
?>
    <ul class="list-group mb-3">
        <?php foreach ($cart as $id => $item): 
            $itemTotal = $item['quantity'] * $item['price']; // Tổng tiền của sản phẩm này
            $totalAmount += $itemTotal; // Cộng dồn vào tổng tiền đơn hàng
        ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <strong><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                <span class="badge bg-primary">Số lượng: <?php echo $item['quantity']; ?></span>
                <span class="badge bg-success"><?php echo number_format($item['price'], 0, ',', '.'); ?> VND</span>
                <span class="badge bg-danger">Tổng: <?php echo number_format($itemTotal, 0, ',', '.'); ?> VND</span>
            </li>
        <?php endforeach; ?>
    </ul>

    <h4 class="text-end text-danger">Tổng thanh toán: <?php echo number_format($totalAmount, 0, ',', '.'); ?> VND</h4>

    <form method="POST" action="/webbanhang/Product/processCheckout">
        <div class="form-group">
            <label for="name">Họ tên:</label>
            <input type="text" id="name" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="phone">Số điện thoại:</label>
            <input type="text" id="phone" name="phone" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="address">Địa chỉ:</label>
            <textarea id="address" name="address" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Thanh toán</button>
    </form>

    <a href="/webbanhang/Product/cart" class="btn btn-secondary mt-2">Quay lại giỏ hàng</a>
<?php } ?>

<?php include 'app/views/shares/footer.php'; ?>
