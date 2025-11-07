<?php include 'app/views/shares/header.php'; ?>

<!-- ⏱️ Tự động chuyển hướng sau 20 giây -->
<script>
    setTimeout(function() {
        window.location.href = "/webbanhang/Product";
    }, 20000); // 20 giây = 20000 ms
</script>

<style>
    .order-success-box {
        background: #fff;
        border-radius: 16px;
        padding: 40px;
        max-width: 600px;
        margin: 60px auto;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        animation: fadeIn 0.6s ease-in-out;
    }

    .order-success-box i {
        font-size: 4rem;
        color: #28a745;
        margin-bottom: 20px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="order-success-box text-center">
    <i class="fas fa-check-circle"></i>
    <h2 class="text-success mb-3">Đặt hàng thành công!</h2>
    <p class="lead">Đơn hàng của bạn sẽ được giao trong vòng <strong>24 giờ tới</strong>.</p>
    <p>📞 Nhân viên sẽ liên hệ với bạn trong thời gian sớm nhất. Vui lòng giữ điện thoại bên cạnh.</p>
    <p class="text-muted mt-4">⏳ Tự động quay về danh mục sản phẩm sau 20 giây...</p>
    <a href="/webbanhang/Product" class="btn btn-primary mt-3 px-4 py-2">⬅ Quay lại danh mục sản phẩm ngay</a>
</div>

<?php include 'app/views/shares/footer.php'; ?>
