<?php include 'app/views/shares/header.php'; ?>

<h2 class="mb-4">Chi tiết phiếu nhập #<?= $order->id ?></h2>

<div class="mb-4">
  <p><strong>Ngày tạo:</strong> <?= date('d/m/Y H:i', strtotime($order->created_at)) ?></p>
  <p><strong>Nhà cung cấp:</strong> <?= htmlspecialchars($order->supplier_name) ?></p>
  <p><strong>Người nhập:</strong> <?= htmlspecialchars($order->user_name) ?></p>
</div>

<table class="table table-bordered">
  <thead class="thead-dark">
    <tr>
      <th>#</th>
      <th>Tên sản phẩm</th>
      <th>Số lượng</th>
      <th>Đơn giá</th>
      <th>Thành tiền</th>
    </tr>
  </thead>
  <tbody>
    <?php 
      $total = 0;
      foreach ($details as $i => $item): 
        $subtotal = $item->quantity * $item->unit_price;
        $total += $subtotal;
    ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($item->product_name) ?></td>
        <td><?= $item->quantity ?></td>
        <td><?= number_format($item->unit_price) ?>₫</td>
        <td><?= number_format($subtotal) ?>₫</td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($details)): ?>
      <tr><td colspan="5" class="text-center">Không có dữ liệu chi tiết</td></tr>
    <?php endif; ?>
  </tbody>
  <?php if (!empty($details)): ?>
  <tfoot>
    <tr>
      <th colspan="4" class="text-right">Tổng cộng:</th>
      <th><?= number_format($total) ?>₫</th>
    </tr>
  </tfoot>
  <?php endif; ?>
</table>

<a href="index.php?controller=stats&action=index" class="btn btn-secondary">← Quay lại</a>

<?php include 'app/views/shares/footer.php'; ?>
