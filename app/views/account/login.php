<?php include 'app/views/shares/header.php'; ?>

<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: #1e1f26;
    }

    .login-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .login-box {
        display: flex;
        flex-wrap: wrap;
        background-color: #2f3640;
        border-radius: 12px;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        max-width: 900px;
        width: 100%;
    }

    .login-left {
        flex: 1;
        background-color:rgb(0, 0, 0);
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px;
    }

    .login-left img {
        width: 100%;
        max-width: 300px;
        border-radius: 8px;
    }

    .login-right {
        flex: 1;
        padding: 40px;
        background-color: #2f3640;
        color: #ffffff;
    }

    .login-right h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 24px;
        color: #f7b600;
        text-align: center;
    }

    .login-form {
        display: flex;
        flex-direction: column;
    }

    .login-form .form-control {
        background-color: #3a3f4b;
        border: none;
        border-radius: 8px;
        padding: 14px;
        margin-bottom: 20px;
        font-size: 15px;
        color: #fff;
    }

    .login-form .form-control::placeholder {
        color: #aaa;
    }

    .login-form .btn {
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

    .login-form .btn:hover {
        background-color: #e6a400;
    }

    .extra {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        margin-bottom: 16px;
    }

    .extra a {
        color: #f7b600;
        text-decoration: none;
    }

    .extra a:hover {
        text-decoration: underline;
    }

    .signup-link {
        margin-top: 20px;
        text-align: center;
        font-size: 14px;
    }

    .signup-link a {
        color: #f7b600;
        text-decoration: none;
        font-weight: 600;
    }

    .signup-link a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .login-box {
            flex-direction: column;
        }

        .login-left,
        .login-right {
            width: 100%;
            padding: 30px;
        }

        .login-left {
            order: 2;
        }

        .login-right {
            order: 1;
        }
    }
</style>

<div class="login-wrapper">
    <div class="login-box">
        <div class="login-left">
            <img src="/webbanhang/public/555.jpg" alt="Login Illustration">
        </div>
        <div class="login-right">
            <h2>ĐĂNG NHẬP TÀI KHOẢN</h2>
            <form class="login-form" action="/webbanhang/account/checklogin" method="post">
                <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập" required>
                <input type="password" name="password" class="form-control" placeholder="Mật khẩu" required>
                <div class="extra">
                    <a href="#">Quên mật khẩu?</a>
                </div>
                <button type="submit" class="btn">ĐĂNG NHẬP</button>
                <div class="signup-link">
                    Chưa có tài khoản? <a href="/webbanhang/account/register">Đăng ký ngay</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
