<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="mb-0">🏬 Danh sách nhà cung cấp</h2>
    <div class="d-flex gap-2">
      <a href="/webbanhang/Supplier/add" class="btn btn-success fw-semibold">➕ Thêm NCC</a>
      <a href="/webbanhang/Supplier/export" class="btn btn-info fw-semibold">📤 Xuất Excel</a>
    </div>
  </div>

  <!-- 🔢 Tổng số nhà cung cấp -->
  <div class="alert alert-secondary fw-semibold">
    📌 Tổng số nhà cung cấp: <strong><?= count($suppliers) ?></strong>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-hover text-center">
      <thead class="thead-dark">
        <tr>
          <th>Mã</th>
          <th>Tên nhà cung cấp</th>
          <th>SĐT</th>
          <th>Địa chỉ</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($suppliers)): ?>
          <?php foreach ($suppliers as $s): ?>
            <tr>
              <td><?= htmlspecialchars($s->code) ?></td>
              <td><?= htmlspecialchars($s->name) ?></td>
              <td><?= htmlspecialchars($s->phone) ?></td>
              <td><?= htmlspecialchars($s->address) ?></td>
              <td>
                <a href="/webbanhang/Supplier/edit/<?= $s->id ?>" class="btn btn-sm btn-outline-warning">✏️ Sửa</a>
                <a href="/webbanhang/Supplier/delete/<?= $s->id ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Bạn có chắc muốn xóa nhà cung cấp này?')">
                   🗑️ Xóa
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-muted">🚫 Không có nhà cung cấp nào được tìm thấy.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
