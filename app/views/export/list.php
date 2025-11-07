<?php include_once __DIR__ . '/../shares/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">📦 Danh sách phiếu xuất</h2>
        <a href="/webbanhang/product/Checkout" class="btn btn-success">
            ➕ Thêm phiếu xuất
        </a>
    </div>

    <!-- 🔍 Thanh tìm kiếm -->
    <form method="GET" action="/webbanhang/Export/search" class="bg-light p-3 rounded shadow-sm mb-4">
        <div class="form-row">
            <div class="col-md-3 mb-2">
                <label>Từ ngày</label>
                <input type="date" name="from" class="form-control" value="<?= $_GET['from'] ?? '' ?>">
            </div>
            <div class="col-md-3 mb-2">
                <label>Đến ngày</label>
                <input type="date" name="to" class="form-control" value="<?= $_GET['to'] ?? '' ?>">
            </div>
            <div class="col-md-4 mb-2">
                <label>Từ khóa</label>
                <input type="text" name="keyword" class="form-control" placeholder="Người tạo hoặc họ tên..." value="<?= $_GET['keyword'] ?? '' ?>">
            </div>
            <div class="col-md-2 mb-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">🔎 Tìm kiếm</button>
            </div>
        </div>
    </form>

    <!-- 📋 Bảng danh sách phiếu xuất -->
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="thead-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Người tạo</th>
                    <th>Họ tên</th>
                    <th>SĐT</th>
                    <th>Địa chỉ</th>
                    <th>Ngày tạo</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><?= htmlspecialchars($o->id) ?></td>
                            <td><?= htmlspecialchars($o->username) ?></td>
                            <td><?= htmlspecialchars($o->fullname) ?></td>
                            <td><?= htmlspecialchars($o->phone) ?></td>
                            <td><?= htmlspecialchars($o->address) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($o->created_at)) ?></td>
                            <td>
                                <a href="/webbanhang/Export/show/<?= $o->id ?>" class="btn btn-sm btn-outline-info">🔍 Xem</a>
                                <a href="/webbanhang/Export/edit/<?= $o->id ?>" class="btn btn-sm btn-outline-warning">✏️ Sửa</a>
                                <a href="/webbanhang/Export/delete/<?= $o->id ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Bạn chắc chắn muốn xóa phiếu xuất này?');">
                                   🗑️ Xóa
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-muted text-center">🚫 Không tìm thấy phiếu xuất nào phù hợp.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include_once __DIR__ . '/../shares/footer.php'; ?>
