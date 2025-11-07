<?php include 'app/views/shares/header.php'; ?>

<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: #1e1f26;
    }

    .register-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        padding: 20px;
    }

    .register-box {
        display: flex;
        flex-wrap: wrap;
        background-color: #2f3640;
        border-radius: 12px;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        max-width: 900px;
        width: 100%;
    }

    .register-left {
        flex: 1;
        background-color:rgb(0, 0, 0);
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px;
    }

    .register-left img {
        width: 100%;
        max-width: 320px;
        border-radius: 10px;
    }

    .register-right {
        flex: 1;
        padding: 40px;
        background-color: #2f3640;
        color: #ffffff;
    }

    .register-right h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 24px;
        color: #f7b600;
        text-align: center;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    .form-control {
        background-color: #3a3f4b;
        border: none;
        border-radius: 8px;
        padding: 14px;
        margin-bottom: 16px;
        font-size: 15px;
        color: #fff;
    }

    .form-control::placeholder {
        color: #aaa;
    }

    .btn-register {
        background-color: #f7b600;
        color: #1e1f26;
        font-weight: 600;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-register:hover {
        background-color: #e6a400;
    }

    .alert {
        background-color: #ffcccc;
        color: #8b0000;
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alert ul {
        padding-left: 18px;
        margin: 0;
    }

    @media (max-width: 768px) {
        .register-box {
            flex-direction: column;
        }

        .register-left,
        .register-right {
            width: 100%;
            padding: 30px;
        }

        .register-left {
            order: 2;
        }

        .register-right {
            order: 1;
        }
    }
</style>

<div class="register-wrapper">
    <div class="register-box">
        <div class="register-left">
            <img src="/webbanhang/public/j.jpg" alt="Register Illustration">
        </div>
        <div class="register-right">
            <h2>Đăng ký tài khoản</h2>

            <?php if (isset($errors)): ?>
                <div class="alert">
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="/webbanhang/account/save">
                <input type="text" class="form-control" name="username" placeholder="Tên đăng nhập" required>
                <input type="text" class="form-control" name="fullname" placeholder="Họ và tên" required>
                <input type="password" class="form-control" name="password" placeholder="Mật khẩu" required>
                <input type="password" class="form-control" name="confirmpassword" placeholder="Xác nhận mật khẩu" required>
                <button type="submit" class="btn-register">Đăng ký</button>
            </form>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
