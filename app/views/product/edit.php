<?php
require_once 'app/helpers/SessionHelper.php';
SessionHelper::start();

// Chỉ cho phép admin truy cập trang sửa
if (!SessionHelper::isAdmin()) {
  // Có thể chuyển hướng hoặc hiện lỗi tuỳ bạn chọn:
  // Option 1: Chuyển về trang danh sách
  header('Location: /webbanhang/Product/list');
  exit;

  // Option 2 (thay cho 2 dòng trên): Dừng lại và hiển thị lỗi
  // die('❌ Bạn không có quyền truy cập vào trang này.');
}

include 'app/views/shares/header.php';
?>

<div class="container mt-5">
  <div class="card shadow-lg rounded-4">
    <div class="card-header bg-primary text-white">
      <h3 class="mb-0">Sửa sản phẩm</h3>
    </div>
    <div class="card-body">
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul>
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="POST" action="/webbanhang/Product/update" enctype="multipart/form-data" onsubmit="return validateForm();">
        <input type="hidden" name="id" value="<?= $product->id ?>">
        <input type="hidden" name="existing_image" value="<?= htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8') ?>">

        <div class="mb-3">
          <label class="form-label fw-bold text-danger" for="name">Tên sản phẩm:</label>
          <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold text-danger" for="description">Mô tả:</label>
          <textarea id="description" name="description" class="form-control" required><?= htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold text-danger" for="price">Giá:</label>
          <input type="number" id="price" name="price" class="form-control" step="0.01" value="<?= htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold text-danger" for="quantity">Số lượng:</label>
          <input type="number" id="quantity" name="quantity" class="form-control" min="0" value="<?= htmlspecialchars($product->quantity, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold text-danger" for="category_id">Danh mục:</label>
          <select id="category_id" name="category_id" class="form-select" required>
            <?php foreach ($categories as $category): ?>
              <option value="<?= $category->id ?>" <?= $category->id == $product->category_id ? 'selected' : '' ?>>
                <?= htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold text-danger" for="image">Hình ảnh (chọn nếu muốn thay):</label>
          <input type="file" id="image" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
        <a href="/webbanhang/Product/list" class="btn btn-secondary ms-2">Quay lại danh sách sản phẩm</a>
      </form>
    </div>
  </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
