<?php
require_once __DIR__ . '/../models/ExportModel.php';
require_once __DIR__ . '/../models/AccountModel.php'; // 🆕 Ghi log
require_once __DIR__ . '/../helpers/SessionHelper.php';
require_once __DIR__ . '/../config/database.php';

class ExportController {
    private $db;
    private $model;
    private $accountModel;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        if ($this->db === null) {
            die("Error: Could not connect to database.");
        }
        $this->model = new ExportModel($this->db);
        $this->accountModel = new AccountModel($this->db);
    }

    // 📋 Hiển thị danh sách phiếu xuất
    public function index() {
        try {
            $orders = $this->model->all();
            include __DIR__ . '/../views/export/list.php';
        } catch (Exception $e) {
            die("Error retrieving export orders: " . $e->getMessage());
        }
    }

    // 👁️ Hiển thị chi tiết một phiếu + Ghi log xem
    public function show($id) {
        try {
            $order = $this->model->getById($id);
            if (!$order) {
                die("Error: Export order with ID $id not found.");
            }
            $details = $this->model->getDetails($id);

            // ✅ Ghi log "Xem phiếu xuất"
            SessionHelper::start();
            if (isset($_SESSION['user'])) {
                $user = $_SESSION['user'];
                $this->accountModel->logAction(
                    $user->id,
                    "Xem phiếu xuất",
                    "Xem chi tiết phiếu xuất #$id"
                );
            }
            

            include __DIR__ . '/../views/export/show.php';
        } catch (Exception $e) {
            die("Error retrieving order details: " . $e->getMessage());
        }
    }

    // ✏️ Hiển thị form sửa
    public function edit($id) {
        try {
            $order = $this->model->getById($id);
            if (!$order) {
                die("Error: Export order with ID $id not found.");
            }
            include __DIR__ . '/../views/export/edit.php';
        } catch (Exception $e) {
            die("Error retrieving order for editing: " . $e->getMessage());
        }
    }

    // 💾 Cập nhật phiếu xuất + Ghi log
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Error: Invalid request method.");
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $fullname = trim($_POST['fullname'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($id <= 0 || empty($fullname) || empty($phone) || empty($address)) {
            die("Error: All fields are required.");
        }

        try {
            $result = $this->model->update($id, $fullname, $phone, $address);
            if ($result) {
                // ✅ Ghi log cập nhật phiếu xuất
                SessionHelper::start();
                if (isset($_SESSION['user'])) {
                    $user = $_SESSION['user'];
                    $this->accountModel->logAction(
                        $user->id,
                        "Cập nhật phiếu xuất",
                        "Cập nhật phiếu xuất #$id"
                    );
                }

                header('Location: /webbanhang/Export');
                exit;
            } else {
                die("Error: Failed to update export order or no changes made.");
            }
        } catch (Exception $e) {
            die("Error updating export order: " . $e->getMessage());
        }
    }

    // ❌ Xoá phiếu xuất + hoàn kho + Ghi log
    public function delete($id) {
        if (empty($id)) {
            die("Error: Order ID is required.");
        }

        try {
            $details = $this->model->getDetails($id);
            foreach ($details as $item) {
                $this->model->increaseProductQuantity($item->product_id, $item->quantity);
            }

            $result = $this->model->delete($id);
            if ($result) {
                // ✅ Ghi log xoá phiếu xuất
                SessionHelper::start();
                if (isset($_SESSION['user'])) {
                    $user = $_SESSION['user'];
                    $this->accountModel->logAction(
                        $user->id,
                        "Xoá phiếu xuất",
                        "Xoá phiếu xuất #$id"
                    );
                }

                header('Location: /webbanhang/Export');
                exit;
            } else {
                die("Error: Export order with ID $id not found.");
            }
        } catch (Exception $e) {
            die("Error deleting export order: " . $e->getMessage());
        }
    }

    // 🔍 Tìm kiếm theo ngày và từ khoá
    public function search() {
        $from = trim($_GET['from'] ?? '');
        $to = trim($_GET['to'] ?? '');
        $keyword = trim($_GET['keyword'] ?? '');

        try {
            $orders = $this->model->search($from, $to, $keyword);
            include __DIR__ . '/../views/export/list.php';
        } catch (Exception $e) {
            die("Error searching export orders: " . $e->getMessage());
        }
    }
}
