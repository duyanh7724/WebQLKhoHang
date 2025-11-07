<?php
require_once 'app/models/CategoryModel.php';

class CategoryController {
    private $model;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->model = new CategoryModel($db);
    }

    // 📋 Hiển thị danh sách danh mục
    public function index() {
        $categories = $this->model->getAll();
        include 'app/views/category/list.php';
    }

    // ➕ Hiển thị form thêm danh mục
    public function add() {
        include 'app/views/category/add.php';
    }

    // 💾 Xử lý thêm danh mục
    public function save() {
        $name = $_POST['name'] ?? '';
        $desc = $_POST['description'] ?? '';
        $this->model->insert($name, $desc);
        header("Location: /webbanhang/Category");
    }

    // ✏️ Hiển thị form sửa
    public function edit() {
        $id = $_GET['id'];
        $category = $this->model->getById($id);
        include 'app/views/category/edit.php';
    }

    // 🔁 Cập nhật danh mục
    public function update() {
        $id = $_POST['id'];
        $name = $_POST['name'] ?? '';
        $desc = $_POST['description'] ?? '';
        $this->model->update($id, $name, $desc);
        header("Location: /webbanhang/Category");
    }

    // 🗑️ Xoá danh mục
    public function delete() {
        $id = $_GET['id'];
        $this->model->delete($id);
        header("Location: /webbanhang/Category");
    }
}
