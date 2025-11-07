<?php
// app/controllers/ImportController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/ImportModel.php';
require_once __DIR__ . '/../models/SupplierModel.php';
require_once __DIR__ . '/../models/ProductModel.php';

class ImportController {
    private $db;
    private $model;
    private $supM;
    private $prodM;

    public function __construct(){
        $this->db    = (new Database())->getConnection();
        $this->model = new ImportModel($this->db);
        $this->supM  = new SupplierModel($this->db);
        $this->prodM = new ProductModel($this->db);
    }

    /**
     * GET /Import
     */
    public function index(){
        // Lấy dữ liệu từ GET để lọc
        $supplier = $_GET['supplier'] ?? '';
        $from     = $_GET['from']     ?? '';
        $to       = $_GET['to']       ?? '';

        // Truy vấn có điều kiện
        $orders = $this->model->getFilteredOrders($supplier, $from, $to);

        // Thống kê tháng hiện tại
        $countThisMonth = $this->model->countOrdersThisMonth();

        include __DIR__ . '/../views/import/list.php';
    }

    /**
     * GET /Import/add
     */
    public function add(){
        $suppliers = $this->supM->all();
        $products  = method_exists($this->prodM, 'getProducts')
                   ? $this->prodM->getProducts()
                   : $this->prodM->all();
        include __DIR__ . '/../views/import/add.php';
    }

    /**
     * POST /Import/save
     */
    public function save(){
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /webbanhang/Import');
            exit;
        }

        $userId     = 1;
        $supplierId = (int)($_POST['supplier_id'] ?? 0);
        $items      = $_POST['items'] ?? [];

        $orderId = $this->model->createOrder($supplierId, $userId);

        foreach ($items as $it) {
            $qty = (int)($it['qty'] ?? 0);
            if ($qty > 0) {
                $pid       = (int)$it['product_id'];
                $unitPrice = (float)$it['unit_price'];
                $this->model->addDetail($orderId, $pid, $qty, $unitPrice);
            }
        }

        header('Location: /webbanhang/Import');
        exit;
    }

    /**
     * GET /Import/delete/{id}
     */
    public function delete($id){
        $this->model->deleteOrder((int)$id);
        header('Location: /webbanhang/Import');
        exit;
    }

    /**
     * GET /Import/show/{id}
     */
    public function show($id){
        $order   = $this->model->getOrderById((int)$id);
        $details = $this->model->getOrderDetails((int)$id);
        include __DIR__ . '/../views/import/show.php';
    }

    /**
     * GET /Import/export
     */
    public function export(){
        $orders = $this->model->exportOrdersCsv();
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename=imports.csv');
        $out = fopen('php://output','w');

        fputcsv($out, ['ID','Ngày tạo','Nhà cung cấp','Người tạo']);

        foreach ($orders as $o) {
            fputcsv($out, [
                $o->id,
                $o->created_at,
                $o->supplier_name,
                $o->operator
            ]);
        }
        fclose($out);
        exit;
    }
}
