<?php
// Bao gồm header
require_once __DIR__ . '/../shares/header.php';
?>

<style>
  .product-detail {
    max-width: 600px;
    margin: 20px auto;
    padding: 15px;
    border: 1px solid #ccc;
    border-radius: 10px;
    background: #fff;
    transition: .3s;
  }
  .product-detail:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,.15);
  }
  .product-detail img {
    max-width: 100%;
    border-radius: 6px;
    margin-bottom: 10px;
  }
  .btn-group-custom {
    display: flex;
    gap: 8px;
    margin-top: 15px;
  }
  .btn-custom {
    padding: 6px 12px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: .3s;
  }
  .btn-add-to-cart {
    background: #3b82f6;
    color: #fff;
  }
  .btn-back {
    background: #6c757d;
    color: #fff;
  }
  .btn-custom:hover {
    opacity: .85;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,.1);
  }
</style>

<div class="container">
    <h2>Chi tiết sản phẩm</h2>
    <div class="product-detail">
        <!-- Hiển thị hình ảnh sản phẩm -->
        <img src="/webbanhang/<?= htmlspecialchars($product->image ?? '') ?>" alt="<?= htmlspecialchars($product->name ?? '') ?>">
        
        <!-- Hiển thị thông tin sản phẩm -->
        <h3><?= htmlspecialchars($product->name ?? '') ?></h3>
        <p><strong>Mô tả:</strong> <?= htmlspecialchars($product->description ?? '') ?></p>
        <p><strong>Giá:</strong> <?= number_format($product->price ?? 0, 0, ',', '.') ?> VND</p>
        <p><strong>Số lượng:</strong> Còn <?= htmlspecialchars($product->quantity ?? 0) ?></p>
        <p><strong>Danh mục:</strong> <?= htmlspecialchars($product->category_name ?? 'Chưa rõ') ?></p>
        
        <!-- Nhóm nút -->
        <div class="btn-group-custom">
            <form action="/webbanhang/Product/addToCart/<?= $product->id ?>" method="POST" style="display: inline-flex; align-items: center; gap: 8px;">
                <input type="number" name="quantity" value="1" min="1" max="<?= $product->quantity ?>" style="width: 60px; padding: 5px;">
                <button type="submit" class="btn-custom btn-add-to-cart">Thêm giỏ hàng</button>
            </form>
            <a href="/webbanhang/Product" class="btn-custom btn-back">Quay lại danh sách</a>
        </div>
    </div>
</div>

<?php
// Bao gồm footer
require_once __DIR__ . '/../shares/footer.php';
?>
