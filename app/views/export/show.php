<?php include_once __DIR__ . '/../shares/header.php'; ?>

<div class="container mt-4">
    <h2>📦 Chi tiết phiếu xuất #<?= isset($order->id) ? $order->id : 'N/A' ?></h2>

    <!-- Thông tin chung -->
    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Người tạo:</strong> <?= htmlspecialchars($order->creator_fullname ?? 'Không rõ') ?></p>
            <p><strong>Họ tên:</strong> <?= htmlspecialchars($order->fullname ?? 'Không xác định') ?></p>
            <p><strong>SĐT:</strong> <?= htmlspecialchars($order->phone ?? 'Không xác định') ?></p>
            <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($order->address ?? 'Không xác định') ?></p>
            <p><strong>Ngày tạo:</strong> <?= htmlspecialchars($order->created_at ?? 'Không xác định') ?></p>
        </div>
    </div>

    <!-- Chi tiết sản phẩm -->
    <h4>📋 Chi tiết sản phẩm</h4>
    <table class="table table-bordered text-center">
        <thead class="thead-light">
            <tr>
                <th>Tên sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Tổng tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($details)): ?>
                <?php 
                    $tongTienTatCa = 0;
                    foreach ($details as $detail): 
                        $qty = $detail->quantity ?? 0;
                        $price = $detail->price ?? 0;
                        $total = $qty * $price;
                        $tongTienTatCa += $total;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($detail->product_name ?? 'Không xác định') ?></td>
                        <td><?= $qty ?></td>
                        <td><?= number_format($price, 0, ',', '.') ?> VNĐ</td>
                        <td><?= number_format($total, 0, ',', '.') ?> VNĐ</td>
                    </tr>
                <?php endforeach; ?>
                <tr class="table-info font-weight-bold">
                    <td colspan="3" class="text-right">Tổng cộng:</td>
                    <td><?= number_format($tongTienTatCa, 0, ',', '.') ?> VNĐ</td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="4">Không có sản phẩm nào.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="/webbanhang/Export" class="btn btn-secondary mt-3">⬅️ Quay lại</a>
</div>

<?php include_once __DIR__ . '/../shares/footer.php'; ?>
