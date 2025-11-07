<?php
/**
 * Central Router – index.php
 * - Là điểm vào trung tâm (entry point) của hệ thống
 * - Có nhiệm vụ phân tích URL, tự động gọi đúng Controller + Action + Tham số
 * - Áp dụng mô hình MVC: Controller điều hướng, Model xử lý DB, View hiển thị
 */

// 👉 Hiển thị lỗi (dùng trong quá trình phát triển)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 👉 Khởi động session để dùng cho login, phân quyền,...
session_start();

/* ------------------------------ Autoload Class ------------------------------ */
// Khi gọi tên class, tự động tìm trong các thư mục sau
spl_autoload_register(function($class) {
    $paths = [
        'app/controllers/' . $class . '.php',  // tìm controller
        'app/models/'      . $class . '.php',  // tìm model
        'app/helpers/'     . $class . '.php'   // tìm helper
    ];
    foreach ($paths as $p) {
        if (file_exists($p)) {
            require_once $p;
            return;
        }
    }
});

/* ------------------------------ Nạp Cấu Hình & Helper ------------------------------ */
// Kết nối database
require_once 'app/config/database.php';
// Hàm hỗ trợ kiểm tra đăng nhập, phân quyền
require_once 'app/helpers/SessionHelper.php';

/* ------------------------------ Phân Tích URL ------------------------------ */
$controllerName = $_GET['controller'] ?? null;
$action         = $_GET['action']     ?? 'index'; // nếu không có thì mặc định là 'index'
$params         = []; // danh sách tham số truyền vào hàm action

// 👉 Nếu không có controller cụ thể, kiểm tra theo kiểu ?url=product/edit/5
if (!$controllerName) {
    $url = $_GET['url'] ?? '';
    $url = trim($url, '/'); // loại bỏ dấu /
    $url = filter_var($url, FILTER_SANITIZE_URL); // lọc ký tự lạ
    $segments = $url === '' ? [] : explode('/', $url); // tách URL theo /

    // ✅ Nếu không có gì → mặc định về trang đăng nhập
    if (empty($segments[0])) {
        $controllerName = 'AccountController';
        $action = 'login';
    } else {
        $controllerName = ucfirst($segments[0]) . 'Controller'; // ví dụ: product → ProductController
        $action         = $segments[1] ?? 'index';               // ví dụ: edit
        $params         = array_slice($segments, 2);            // lấy các tham số sau đó
    }
} else {
    // Nếu đã có sẵn controller từ ?controller=...
    $controllerName = ucfirst($controllerName) . 'Controller';
}

/* ------------------------------ Thực Thi Controller ------------------------------ */
// Kiểm tra file controller có tồn tại không
$controllerPath = 'app/controllers/' . $controllerName . '.php';
if (!file_exists($controllerPath)) {
    exit('❌ Không tìm thấy Controller: ' . htmlspecialchars($controllerName));
}
require_once $controllerPath;

// Khởi tạo đối tượng controller
$controller = new $controllerName();

// Kiểm tra action có tồn tại không
if (!method_exists($controller, $action)) {
    exit('❌ Không tìm thấy Action: ' . htmlspecialchars($action));
}

// ✅ Gọi hàm trong controller tương ứng:
// Ưu tiên lấy tham số từ ?id= nếu có (dùng cho edit($id), delete($id)...)
if (!empty($_GET['id'])) {
    call_user_func([$controller, $action], $_GET['id']);
} else {
    call_user_func_array([$controller, $action], $params); // gọi với các tham số còn lại
}
