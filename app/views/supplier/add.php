<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5">
  <h3>➕ Thêm nhà cung cấp</h3>
  <form method="POST" action="/webbanhang/Supplier/save" class="w-50">
    <div class="form-group">
      <label for="code">Mã NCC</label>
      <input type="text" id="code" name="code" class="form-control" required>
    </div>
    <div class="form-group">
      <label for="name">Tên NCC</label>
      <input type="text" id="name" name="name" class="form-control" required>
    </div>
    <div class="form-group">
      <label for="phone">Số ĐT</label>
      <input type="text" id="phone" name="phone" class="form-control">
    </div>
    <div class="form-group">
      <label for="address">Địa chỉ</label>
      <input type="text" id="address" name="address" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary mt-3">Lưu nhà cung cấp</button>
    <a href="/webbanhang/Supplier" class="btn btn-secondary mt-3">Huỷ</a>
  </form>
</div>

<?php include 'app/views/shares/footer.php'; ?>
