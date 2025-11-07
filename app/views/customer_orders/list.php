<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4">📦 Danh sách đơn đặt hàng của khách</h2>

    <!-- 🔍 Form lọc và tìm kiếm -->
    <form method="GET" action="/webbanhang/CustomerOrder" class="row g-3 mb-4">
        <div class="col-md-3">
            <label>📆 Tháng</label>
            <select name="month" class="form-control">
                <option value="">-- Chọn tháng --</option>
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?= $m ?>" <?= isset($_GET['month']) && $_GET['month'] == $m ? 'selected' : '' ?>>Tháng <?= $m ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label>📅 Năm</label>
            <select name="year" class="form-control">
                <?php for ($y = date('Y'); $y >= 2022; $y--): ?>
                    <option value="<?= $y ?>" <?= isset($_GET['year']) && $_GET['year'] == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label>🔍 Từ khoá tìm kiếm</label>
            <input type="text" name="keyword" class="form-control" placeholder="Tên / SĐT / Email"
                   value="<?= $_GET['keyword'] ?? '' ?>">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Lọc / Tìm</button>
        </div>
    </form>

    <?php if (!empty($orders)): ?>
        <table class="table table-bordered table-hover shadow-sm bg-white">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Khách hàng</th>
                    <th>SĐT</th>
                    <th>Email</th>
                    <th>Ngày tạo</th>
                    <th>⏳ Thời gian còn lại</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): 
                    $createdAt = strtotime($order->created_at);
                    $expireAt = $createdAt + 24 * 3600;
                    $now = time();
                    $timeLeft = max(0, $expireAt - $now);
                ?>
                    <tr>
                        <td><?= $order->id ?></td>
                        <td><?= htmlspecialchars($order->fullname) ?></td>
                        <td><?= htmlspecialchars($order->phone) ?></td>
                        <td><?= htmlspecialchars($order->email) ?></td>
                        <td><?= date('d/m/Y H:i', $createdAt) ?></td>

                        <td>
                            <?php if (!$order->approved): ?>
                                <span id="timer-<?= $order->id ?>" class="badge bg-danger"></span>
                                <script>
                                    (function() {
                                        let total = <?= $timeLeft ?>;
                                        const el = document.getElementById("timer-<?= $order->id ?>");
                                        function updateTimer() {
                                            const hours = Math.floor(total / 3600);
                                            const minutes = Math.floor((total % 3600) / 60);
                                            const seconds = total % 60;
                                            el.textContent = `${hours}h ${minutes}m ${seconds}s`;
                                            if (total <= 0) {
                                                el.textContent = "⏰ Hết hạn";
                                                el.className = "badge bg-secondary";
                                            } else {
                                                total--;
                                                setTimeout(updateTimer, 1000);
                                            }
                                        }
                                        updateTimer();
                                    })();
                                </script>
                            <?php else: ?>
                                <span class="badge bg-success">✅ Đã duyệt</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <a href="/webbanhang/CustomerOrder/show/<?= $order->id ?>" class="btn btn-sm btn-info">👁 Xem</a>

                            <?php if (!$order->approved): ?>
                                <a href="/webbanhang/CustomerOrder/edit/<?= $order->id ?>" class="btn btn-sm btn-warning">✏ Sửa</a>
                                <a href="/webbanhang/CustomerOrder/delete/<?= $order->id ?>" 
                                   onclick="return confirm('Bạn có chắc muốn xoá đơn hàng này?');" 
                                   class="btn btn-sm btn-danger">🗑 Xoá</a>
                                <a href="/webbanhang/CustomerOrder/approve/<?= $order->id ?>" 
                                   onclick="return confirm('Xác nhận duyệt đơn này?');"
                                   class="btn btn-sm btn-success">✔️ Duyệt</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">❗ Không tìm thấy đơn hàng nào phù hợp.</div>
    <?php endif; ?>
</div>

<?php include 'app/views/shares/footer.php'; ?>
