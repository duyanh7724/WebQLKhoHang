<?php
require_once 'app/models/CustomerOrderModel.php';
require_once 'app/models/ProductModel.php';
require_once 'app/config/database.php';

class CustomerOrderController {
    private $model;
    private $productModel;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->model = new CustomerOrderModel($db);
        $this->productModel = new ProductModel($db);
    }

    public function index() {
        // ✅ Xoá đơn chưa duyệt quá 24h
        $this->model->deleteExpiredUnapproved();

        $orders = [];

        // ✅ Lọc theo tháng/năm
        if (isset($_GET['month']) && isset($_GET['year']) && $_GET['month'] !== '' && $_GET['year'] !== '') {
            $month = $_GET['month'];
            $year  = $_GET['year'];
            $orders = $this->model->filterByMonthYear($month, $year);

        // ✅ Tìm kiếm theo từ khoá
        } elseif (isset($_GET['keyword']) && $_GET['keyword'] !== '') {
            $keyword = trim($_GET['keyword']);
            $orders = $this->model->search($keyword);

        // ✅ Hiển thị tất cả
        } else {
            $orders = $this->model->getAll();
        }

        include 'app/views/customer_orders/list.php';
    }

    public function show($id) {
        $order = $this->model->getById($id);
        include 'app/views/customer_orders/show.php';
    }

    public function delete($id) {
        $order = $this->model->getById($id);
        if (!$order) exit('Không tìm thấy đơn hàng.');

        // ✅ Chỉ cho phép xóa nếu chưa duyệt
        if ($order->approved) {
            exit('Không thể xoá đơn đã duyệt.');
        }

        // ✅ Hoàn lại số lượng vào bảng product
        $cart = json_decode($order->cart_data, true);
        foreach ($cart as $productId => $item) {
            $this->productModel->increaseQuantity($productId, $item['quantity']);
        }

        $this->model->delete($id);
        header("Location: /webbanhang/CustomerOrder");
    }

    public function edit($id) {
        $order = $this->model->getById($id);
        if ($order->approved) {
            exit('Không thể sửa đơn đã duyệt.');
        }
        include 'app/views/customer_orders/edit.php';
    }

    public function update() {
        $id      = $_POST['id'];
        $name    = $_POST['fullname'];
        $phone   = $_POST['phone'];
        $email   = $_POST['email'];
        $address = $_POST['address'];
        $note    = $_POST['note'];

        $order = $this->model->getById($id);
        if ($order->approved) {
            exit('Không thể cập nhật đơn đã duyệt.');
        }

        $this->model->update($id, $name, $phone, $email, $address, $note);
        header("Location: /webbanhang/CustomerOrder");
    }

    public function approve($id) {
        $this->model->approve($id);
        header("Location: /webbanhang/CustomerOrder");
    }
}
