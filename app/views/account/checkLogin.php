<?php include 'app/views/shares/header.php'; ?>

<style>
    .alert-container {
        margin-top: 80px;
        padding: 40px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
        text-align: center;
    }

    .alert-container h2 {
        font-weight: bold;
        color: #dc3545;
    }

    .alert-container p {
        font-size: 16px;
        margin-top: 20px;
        color: #333;
    }

    .btn-back {
        margin-top: 25px;
    }
</style>

<div class="alert-container">
    <h2>Đăng nhập thất bại</h2>

    <div class="alert alert-danger" role="alert">
        <p>
            <?= isset($errorMessage) 
                ? htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') 
                : "Tài khoản không hợp lệ hoặc không tồn tại!"; ?>
        </p>
    </div>

    <a href="/webbanhang/account/login" class="btn btn-primary btn-back">Quay lại đăng nhập</a>
</div>

<?php include 'app/views/shares/footer.php'; ?>
