<?php
require_once 'app/config/database.php';
require_once 'app/models/SupplierModel.php';

class SupplierController {
    private $db, $model;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->model = new SupplierModel($this->db);
    }

    /* Danh sách */
    public function index() {
        $suppliers = $this->model->all();
        include 'app/views/supplier/list.php';
    }

    /* Hiển thị form thêm */
    public function add() {
        include 'app/views/supplier/add.php';
    }

    /* Lưu nhà cung cấp mới */
    public function save() {
        $this->model->create(
            $_POST['code'],
            $_POST['name'],
            $_POST['phone'],
            $_POST['address']
        );
        header('Location: /webbanhang/Supplier');
        exit;
    }

    /* Hiển thị form sửa */
    public function edit($id) {
        $supplier = $this->model->find($id);
        include 'app/views/supplier/edit.php';
    }

    /* Cập nhật */
    public function update() {
        $this->model->update(
            $_POST['id'],
            $_POST['code'],
            $_POST['name'],
            $_POST['phone'],
            $_POST['address']
        );
        header('Location: /webbanhang/Supplier');
        exit;
    }

    /* Xóa */
    public function delete($id) {
        $this->model->delete($id);
        header('Location: /webbanhang/Supplier');
        exit;
    }

    /* Xuất CSV/Excel */
    public function export() {
        // Nén BOM UTF-8 để Excel nhận đúng encoding
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="suppliers.csv"');
        echo "\xEF\xBB\xBF"; // UTF-8 BOM

        $out = fopen('php://output', 'w');
        // Dùng dấu chấm phẩy cho delimiter (thích hợp Excel khu vực Việt Nam)
        fputcsv($out, ['Mã', 'Tên', 'SĐT', 'Địa chỉ'], ';');

        foreach ($this->model->all() as $s) {
            fputcsv(
                $out,
                [
                    $s->code,
                    $s->name,
                    $s->phone,
                    $s->address
                ],
                ';'
            );
        }

        fclose($out);
        exit;
    }
}
