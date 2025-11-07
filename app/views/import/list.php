<?php include __DIR__ . '/../shares/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">📦 Danh sách phiếu nhập</h2>
        <a href="/webbanhang/Import/add" class="btn btn-success">
            ➕ Thêm phiếu nhập
        </a>
    </div>

    <!-- 🔍 Form tìm kiếm -->
    <form method="GET" class="bg-light p-3 rounded shadow-sm mb-4">
        <div class="form-row">
            <div class="col-md-4 mb-2">
                <input type="text" name="supplier" class="form-control" placeholder="🔎 Tên nhà cung cấp" value="<?= $_GET['supplier'] ?? '' ?>">
            </div>
            <div class="col-md-3 mb-2">
                <input type="date" name="from" class="form-control" value="<?= $_GET['from'] ?? '' ?>">
            </div>
            <div class="col-md-3 mb-2">
                <input type="date" name="to" class="form-control" value="<?= $_GET['to'] ?? '' ?>">
            </div>
            <div class="col-md-2 mb-2 text-right">
                <button type="submit" class="btn btn-primary btn-block">Tìm kiếm</button>
            </div>
        </div>
        <div class="text-right">
            <a href="/webbanhang/Import/list" class="btn btn-sm btn-outline-secondary">🧹 Reset bộ lọc</a>
        </div>
    </form>

    <!-- 📊 Thống kê -->
    <div class="alert alert-info">
        <strong>📅 Tổng số phiếu nhập trong tháng này:</strong> <?= $countThisMonth ?? 0 ?>
    </div>

    <!-- 📋 Danh sách phiếu -->
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="thead-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Mã phiếu</th>
                    <th>Nhà cung cấp</th>
                    <th>Người tạo</th>
                    <th>Ngày tạo</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $idx => $o): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><?= htmlspecialchars($o->id) ?></td>
                            <td><?= htmlspecialchars($o->supplier_name) ?></td>
                            <td><?= htmlspecialchars($o->operator ?? 'Không rõ') ?></td>

                            <td><?= date('d/m/Y H:i', strtotime($o->created_at)) ?></td>
                            <td>
                                <a href="/webbanhang/Import/show/<?= $o->id ?>" class="btn btn-sm btn-outline-info">🔍 Chi tiết</a>
                                <a href="/webbanhang/Import/delete/<?= $o->id ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Bạn có chắc muốn xóa phiếu nhập này?')">
                                   🗑️ Xóa
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">🚫 Không có phiếu nhập nào phù hợp.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../shares/footer.php'; ?>
