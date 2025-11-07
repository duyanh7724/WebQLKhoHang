<?php include 'app/views/shares/header.php'; ?>

<?php
$data = $_GET['data'] ?? '';
$prefill = [];

if ($data) {
    $parts = explode('|', $data);
    if (count($parts) >= 5) {
        $prefill = [
            'name'        => $parts[0],
            'description' => $parts[1],
            'price'       => $parts[2],
            'quantity'    => $parts[3],
            'category_id' => $parts[4],
            'image'       => $parts[5] ?? '',
        ];
    }
}
?>

<style>
  .bg-black-custom { background-color: #212529 !important; }
  .text-orange     { color:rgb(245, 241, 235) !important; }
  .btn-orange      { background-color: #FFA500; color: #000; border: none; }
  .btn-orange:hover { background-color: #e69500; color: #fff; }
</style>

<div class="container mt-5">
  <div class="card shadow-lg rounded-4">
    <div class="card-header bg-black-custom text-orange d-flex justify-content-between align-items-center">
      <h3 class="mb-0">🛒 Thêm sản phẩm mới</h3>
      <a href="/webbanhang/Product/scanQR" class="btn btn-orange fw-bold">📷 Quét mã QR</a>
    </div>

    <div class="card-body">
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="POST" action="/webbanhang/Product/save" enctype="multipart/form-data">
        <input type="hidden" name="image_qr" value="<?= htmlspecialchars($prefill['image'] ?? '') ?>">

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-bold text-danger" for="name">Tên sản phẩm</label>
            <input type="text" name="name" id="name" class="form-control" required
              placeholder="Nhập tên sản phẩm"
              value="<?= htmlspecialchars($prefill['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label fw-bold text-danger" for="price">Giá (VNĐ)</label>
            <input type="number" name="price" id="price" class="form-control" step="0.01" required
              placeholder="VD: 15000000"
              value="<?= htmlspecialchars($prefill['price'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-bold text-danger" for="quantity">Số lượng</label>
            <input type="number" name="quantity" id="quantity" class="form-control" min="0" required
              value="<?= htmlspecialchars($prefill['quantity'] ?? '0', ENT_QUOTES, 'UTF-8') ?>">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label fw-bold text-danger" for="category_id">Danh mục</label>
            <select name="category_id" id="category_id" class="form-select" required>
              <option value="">-- Chọn danh mục --</option>
              <?php foreach ($categories as $category): ?>
                <option value="<?= $category->id ?>"
                  <?= (isset($prefill['category_id']) && $prefill['category_id'] == $category->id) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold text-danger" for="description">Mô tả</label>
          <textarea name="description" id="description" class="form-control" rows="4" required
            placeholder="Mô tả chi tiết sản phẩm"><?= htmlspecialchars($prefill['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold text-danger" for="image">Hình ảnh</label>
          <input type="file" name="image" id="image" class="form-control" accept="image/*">
          <?php if (!empty($prefill['image'])): ?>
            <div class="mt-3">
              <img src="/webbanhang/<?= htmlspecialchars($prefill['image']) ?>" alt="Ảnh từ QR"
                   class="img-thumbnail shadow-sm border" style="max-height: 180px;">
            </div>
          <?php endif; ?>
        </div>

        <div class="d-flex gap-3 flex-wrap mt-4">
          <button type="submit" class="btn btn-orange fw-semibold">➕ Thêm sản phẩm</button>
          <a href="/webbanhang/Product/index" class="btn btn-dark fw-semibold">⬅️ Quay lại danh sách</a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
