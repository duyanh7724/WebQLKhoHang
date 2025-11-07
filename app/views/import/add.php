<?php include __DIR__ . '/../shares/header.php'; ?>

<h1 class="mb-4">Thêm phiếu nhập</h1>

<form method="POST" action="/webbanhang/Import/save" id="importForm">
  <div class="form-group">
    <label for="supplier_id">Nhà cung cấp</label>
    <select name="supplier_id" id="supplier_id" class="form-control" required>
      <option value="">-- Chọn NCC --</option>
      <?php foreach ($suppliers as $sup): ?>
        <option value="<?= $sup->id ?>"><?= htmlspecialchars($sup->name) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="row">
    <!-- Bên trái: danh sách sản phẩm -->
    <div class="col-md-8">
      <h5>Chọn sản phẩm</h5>
      <table class="table table-bordered" id="productsTable">
        <thead>
          <tr>
            <th>#</th>
            <th>Tên</th>
            <th>Kho</th>
            <th>Giá</th>
            <th style="width:100px">SL</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $i => $p): ?>
            <tr data-id="<?= $p->id ?>">
              <td><?= $i + 1 ?></td>
              <td class="prod-name"><?= htmlspecialchars($p->name) ?></td>
              <td><?= $p->quantity ?></td>
              <td class="prod-price" data-value="<?= $p->price ?>">
                <?= number_format($p->price) ?>
              </td>
              <td>
                <input type="number" class="form-control prod-qty" min="1" value="1">
              </td>
              <td>
                <button type="button" class="btn btn-sm btn-primary add-item-btn">
                  Thêm
                </button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Bên phải: chi tiết nhập -->
    <div class="col-md-4">
      <h5>Chi tiết nhập</h5>
      <table class="table table-bordered" id="itemsTable">
        <thead>
          <tr>
            <th>#</th>
            <th>SP</th>
            <th>SL</th>
            <th>Giá</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          <!-- JavaScript sẽ chèn vào đây -->
        </tbody>
      </table>
    </div>
  </div>

  <button type="submit" class="btn btn-success mt-3">Lưu phiếu nhập</button>
</form>

<?php include __DIR__ . '/../shares/footer.php'; ?>

<script>
  document.addEventListener('DOMContentLoaded', function(){
    const itemsTbody = document.querySelector('#itemsTable tbody');
    let idx = 0;

    // Khi bấm "Thêm" trên mỗi dòng sản phẩm
    document.querySelectorAll('.add-item-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const row = btn.closest('tr');
        const pid = row.dataset.id;
        const name = row.querySelector('.prod-name').innerText.trim();
        const price = parseFloat(row.querySelector('.prod-price').dataset.value);
        const qtyInput = row.querySelector('.prod-qty');
        const qty = parseInt(qtyInput.value) || 0;

        if (qty <= 0) {
          alert('Số lượng phải lớn hơn 0');
          return;
        }

        // Tạo 1 dòng chi tiết
        const tr = document.createElement('tr');
        tr.dataset.index = idx;

        tr.innerHTML = `
          <td>${idx + 1}</td>
          <td>${name}</td>
          <td>${qty}</td>
          <td>${price.toLocaleString()}</td>
          <td>
            <input type="hidden" name="items[${idx}][product_id]"  value="${pid}">
            <input type="hidden" name="items[${idx}][qty]"         value="${qty}">
            <input type="hidden" name="items[${idx}][unit_price]"  value="${price}">
            <button type="button" class="btn btn-sm btn-danger remove-item-btn">Xóa</button>
          </td>`;

        // Xử lý nút Xóa trong chi tiết
        tr.querySelector('.remove-item-btn')
          .addEventListener('click', () => tr.remove());

        itemsTbody.appendChild(tr);
        idx++;
      });
    });
  });
</script>
