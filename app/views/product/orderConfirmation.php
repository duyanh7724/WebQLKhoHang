<?php include 'app/views/shares/header.php'; ?>

<div class="container text-center mt-5">
  <h1 class="fw-bold">Xác nhận đơn hàng</h1>
  <p>Cảm ơn bạn đã đặt hàng. Đơn hàng của bạn đã được xử lý thành công.</p>

  <!-- Nút quay lại danh sách -->
  <a href="/webbanhang/Product" class="btn btn-primary mt-2">Tiếp tục mua sắm</a>

  <p class="text-muted mt-3">
    Bạn sẽ được chuyển về trang sản phẩm sau
    <span id="countdown">20</span> giây...
  </p>
</div>

<script>
(function () {
  let remaining = 20;
  const el = document.getElementById('countdown');
  const timer = setInterval(() => {
    remaining--;
    el.textContent = remaining;
    if (remaining === 0) {
      clearInterval(timer);
      window.location.href = '/webbanhang/Product';
    }
  }, 1000);
})();
</script>

<?php include 'app/views/shares/footer.php'; ?>
