<?php
// app/controllers/StatsController.php
require_once 'app/config/database.php';
require_once 'app/models/StatsModel.php';

class StatsController
{
    private $db;
    private $model;

    public function __construct()
    {
        $this->db    = (new Database())->getConnection();
        $this->model = new StatsModel($this->db);
    }

    public function index()
    {
        // Thống kê tổng quan
        $totalStock     = $this->model->countProducts();
        $totalSuppliers = $this->model->countSuppliers();
        $totalUsers     = $this->model->countUsers();

        // 📈 Thống kê nâng cao
        $revenue        = $this->model->getRevenueThisMonth();
        $importCount    = $this->model->getImportCountThisMonth();
        $exportCount    = $this->model->getExportCountThisMonth();
        $bestSelling    = $this->model->getBestSellingProductThisMonth();
        $chartData      = $this->model->getChartDataThisMonth();

        // 🆕 Biểu đồ mở rộng
        $categoryStats  = $this->model->getProductQuantityByCategory();
        $exportStats    = $this->model->getExportOrdersByMonth();
        $importStats    = $this->model->getImportOrdersByMonth();
        $customerStats  = $this->model->getCustomerOrdersByMonth();

        // Render view
        include 'app/views/stats/dashboard.php';
    }

    public function show()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            die('Thiếu mã đơn cần xem chi tiết');
        }

        $order   = $this->model->getOrderById($id);
        $details = $this->model->getOrderDetails($id);

        if (!$order) {
            die('Không tìm thấy đơn hàng');
        }

        include 'app/views/stats/show.php';
    }

    // ✅ Trả về dữ liệu biểu đồ phiếu xuất theo sản phẩm trong tháng hiện tại
    public function exportProductChart()
    {
        $data = $this->model->getExportStatsByProductThisMonth();
        header('Content-Type: application/json');
        echo json_encode($data);
    }
    // ✅ Trả về dữ liệu biểu đồ phiếu nhập theo sản phẩm trong tháng hiện tại
public function importProductChart()
{
    $data = $this->model->getImportStatsByProductThisMonth();
    header('Content-Type: application/json');
    echo json_encode($data);
}

}
