<?php
class SessionHelper {
    // Khởi động session nếu chưa có
    public static function start() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Kiểm tra người dùng đã đăng nhập chưa
    public static function isLoggedIn() {
        self::start();
        return isset($_SESSION['user']);
    }

    // Kiểm tra người dùng có phải là admin không
    public static function isAdmin() {
        self::start();
        return isset($_SESSION['user']) && ($_SESSION['user']->role === 'admin');
    }

    // Quyền sửa sản phẩm (hiện tại chỉ admin)
    public static function canEditProduct() {
        return self::isAdmin();
    }

    // Lấy vai trò người dùng
    public static function getRole() {
        self::start();
        return $_SESSION['user']->role ?? 'guest';
    }

    // Lấy ID người dùng hiện tại
    public static function getUserId() {
        self::start();
        return $_SESSION['user']->id ?? null;
    }

    // Lấy tên người dùng hiện tại
    public static function getUsername() {
        self::start();
        return $_SESSION['user']->username ?? null;
    }

    // Thoát đăng nhập
    public static function logout() {
        self::start();
        unset($_SESSION['user']);
    }
}
?>
