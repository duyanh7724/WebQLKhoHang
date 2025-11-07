<?php
require_once 'app/config/database.php';
require_once 'app/models/AccountModel.php';

class UserController {
    private $model;

    public function __construct() {
        // ✅ Khởi tạo kết nối đúng cách
        $db = new Database();
        $this->model = new AccountModel($db->getConnection());
    }

    // 📋 Hiển thị danh sách tài khoản (có tìm kiếm)
    public function list() {
        $keyword = $_GET['keyword'] ?? '';
        $users = $this->model->getAllUsers($keyword);
        include 'app/views/user/list.php';
    }

    // ✏️ Hiển thị form sửa tài khoản
    public function edit() {
        $id = $_GET['id'];
        $user = $this->model->getUserById($id);
        include 'app/views/user/edit.php';
    }

    // 💾 Cập nhật tài khoản
    public function update() {
        $id = $_POST['id'];
        $fullname = $_POST['fullname'];
        $password = $_POST['password'];
        $this->model->updateUser($id, $fullname, $password);
        header('Location: index.php?controller=user&action=list');
    }

    // 🗑️ Xoá nhân viên
    public function delete() {
        $id = $_GET['id'];
        $this->model->deleteUser($id);
        header('Location: index.php?controller=user&action=list');
    }

    // 👁️ Xem lịch sử đăng nhập (có action và detail)
    public function log() {
        $id = $_GET['id'];
        $user = $this->model->getUserById($id);
        $logs = $this->model->getLoginHistory($id);
        include 'app/views/user/log.php';
    }

    // 🔍 Xem chi tiết nhân viên (hiển thị thông tin + log hành động)
    public function detail() {
        $id = $_GET['id'];
        $user = $this->model->getUserById($id);
        $logs = $this->model->getLoginHistory($id); // Có thêm action & detail
        include 'app/views/user/detail.php'; // ➕ bạn cần tạo view này
    }
}
