<?php
require_once 'app/helpers/SessionHelper.php';
include 'app/views/shares/header.php';
?>

<style>
/* === Giao diện danh sách sản phẩm === */
.product-container {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 20px;
}

/* === Thẻ sản phẩm === */
.product-card {
  background-color: #f8fafc;
  border-radius: 12px;
  padding: 18px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  transition: all 0.3s ease;
  min-height: 460px;
}

.product-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 18px rgba(0, 0, 0, 0.1);
}

.product-card img {
  max-height: 150px;
  width: 100%;
  object-fit: contain;
  margin-bottom: 12px;
  border-radius: 8px;
}

.product-card h4 a {
  font-size: 16px;
  font-weight: bold;
  color: #0f172a;
  text-decoration: none;
}

.product-card h4 a:hover {
  color: #2563eb;
}

.product-card p {
  margin: 4px 0;
  font-size: 14px;
  color: #334155;
  min-height: 20px;
}

/* === Badge số lượng === */
.stock-wrapper {
  margin-top: 12px;
  text-align: left;
}

.badge-stock {
  display: inline-block;
  padding: 6px 12px;
  font-size: 13px;
  font-weight: 500;
  border-radius: 6px;
}

.badge-stock.instock {
  background-color: #d1fae5;
  color: #047857;
}

.badge-stock.warning {
  background-color: #fef9c3;
  color: #92400e;
}

.badge-stock.out {
  background-color: #fee2e2;
  color: #991b1b;
}

/* === Nút thao tác === */
.btn-group-custom {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 10px;
}

.btn-custom {
  padding: 6px 12px;
  font-size: 13px;
  font-weight: 600;
  border-radius: 6px;
  text-decoration: none;
  transition: all 0.2s ease;
  border: none;
  display: inline-block;
  cursor: pointer;
  white-space: nowrap;
}

.btn-edit {
  background-color: #fde68a;
  color: #78350f;
}

.btn-delete {
  background-color: #fecaca;
  color: #7f1d1d;
}

.btn-add-to-cart {
  background-color: #2f3640;
  color: #ffffff;
}

.btn-view-details {
  background-color:rgb(245, 127, 1);
  color: #ffffff;
}

.btn-custom:hover {
  opacity: 0.95;
  transform: translateY(-1px);
}

/* === Bộ lọc === */
.filter-form {
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
  align-items: center;
  margin-bottom: 30px;
}

.filter-form input,
.filter-form select {
  padding: 8px 12px;
  font-size: 14px;
  border-radius: 6px;
  border: 1px solid #cbd5e1;
  background-color: #ffffff;
  color: #1e293b;
}
</style>

<!-- === Header + nút === -->
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="mb-0">📦 Danh sách sản phẩm</h1>
  <div>
    <a href="/webbanhang/Product/add" class="btn btn-success me-2">➕ Thêm sản phẩm mới</a>
    <a href="/webbanhang/Cart" class="btn btn-outline-primary">🛒 Giỏ hàng</a>
  </div>
</div>

<div class="alert alert-info fw-semibold">
  📌 Tổng số sản phẩm hiện có: <strong><?= count($products) ?></strong>
</div>

<!-- === Bộ lọc === -->
<form method="GET" class="filter-form">
  <input type="text" name="search" class="form-control w-25" placeholder="🔍 Tìm kiếm sản phẩm..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
  <select name="category" class="form-select w-25">
    <option value="">-- Tất cả danh mục --</option>
    <?php foreach ($categories as $cat): ?>
      <option value="<?= $cat->id ?>" <?= (($_GET['category'] ?? '') == $cat->id) ? 'selected' : '' ?>>
        <?= htmlspecialchars($cat->name) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <select name="sort" class="form-select w-25">
    <option value="">-- Sắp xếp theo giá --</option>
    <option value="price_asc"  <?= (($_GET['sort'] ?? '') == 'price_asc')  ? 'selected' : '' ?>>Giá thấp → cao</option>
    <option value="price_desc" <?= (($_GET['sort'] ?? '') == 'price_desc') ? 'selected' : '' ?>>Giá cao → thấp</option>
  </select>
  <button class="btn btn-primary">Lọc</button>
</form>

<!-- === Danh sách sản phẩm === -->
<?php if ($products): ?>
  <div class="product-container">
    <?php foreach ($products as $p): ?>
      <div class="product-card">
        <div class="info-section">
          <h4><a href="/webbanhang/Product/show/<?= $p->id ?>"><?= htmlspecialchars($p->name) ?></a></h4>
          <?php if ($p->image): ?>
            <img src="/webbanhang/<?= $p->image ?>" alt="Ảnh sản phẩm">
          <?php endif; ?>
          <p>
  <?= htmlspecialchars(mb_strimwidth($p->description, 0, 60, '...')) ?>
</p>

          <p>💰 Giá: <?= number_format($p->price, 0, ',', '.') ?> VND</p>
          <p>📂 Danh mục: <?= htmlspecialchars($p->category_name) ?></p>
        </div>

        <!-- ✅ Badge di chuyển xuống dưới -->
        <div class="stock-wrapper">
          <?php if ($p->quantity == 0): ?>
            <span class="badge-stock out">Hết hàng</span>
          <?php elseif ($p->quantity < 5): ?>
            <span class="badge-stock warning">Sắp hết (<?= $p->quantity ?>)</span>
          <?php else: ?>
            <span class="badge-stock instock">Còn <?= $p->quantity ?></span>
          <?php endif; ?>
        </div>

        <!-- Nút chức năng -->
        <div class="btn-group-custom">
          <?php if (SessionHelper::isAdmin()): ?>
            <a class="btn-custom btn-edit" href="/webbanhang/Product/edit/<?= $p->id ?>">🖊 Sửa</a>
          <?php endif; ?>

          <?php if ($p->quantity == 0): ?>
            <a class="btn-custom btn-delete" href="/webbanhang/Product/delete/<?= $p->id ?>" onclick="return confirm('Bạn chắc muốn xoá sản phẩm này?');">🗑 Xoá</a>
          <?php endif; ?>

          <?php if ($p->quantity > 0): ?>
            <a class="btn-custom btn-add-to-cart" href="/webbanhang/Product/addToCart/<?= $p->id ?>">🛒 Thêm giỏ</a>
          <?php endif; ?>

          <a class="btn-custom btn-view-details" href="/webbanhang/Product/show/<?= $p->id ?>">🔍 Xem</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="alert alert-warning">🚫 Không có sản phẩm nào phù hợp.</div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
