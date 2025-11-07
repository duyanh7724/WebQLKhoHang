<?php
// app/models/StatsModel.php

class StatsModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Tổng số sản phẩm trong kho
    public function countProducts()
    {
        $stmt = $this->conn->query("SELECT SUM(quantity) AS total_stock FROM product");
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total_stock'] ?? 0;
    }

    // Tổng số nhà cung cấp
    public function countSuppliers()
    {
        $stmt = $this->conn->query("SELECT COUNT(*) AS total_suppliers FROM supplier");
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total_suppliers'] ?? 0;
    }

    // Tổng số người dùng
    public function countUsers()
    {
        $stmt = $this->conn->query("SELECT COUNT(*) AS total_users FROM users");
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total_users'] ?? 0;
    }

    // 📥 Danh sách phiếu nhập lọc theo ngày
    public function getTransactions($from = null, $to = null)
    {
        $sql = "
            SELECT 
                io.id,
                io.created_at,
                s.name AS customer_name,
                SUM(iod.quantity) AS total_qty
            FROM import_orders io
            JOIN supplier s ON s.id = io.supplier_id
            LEFT JOIN import_order_details iod ON iod.import_order_id = io.id
            WHERE 1=1
        ";

        if ($from) {
            $sql .= " AND io.created_at >= :from";
        }
        if ($to) {
            $sql .= " AND io.created_at <= :to";
        }

        $sql .= "
            GROUP BY io.id, io.created_at, s.name
            ORDER BY io.created_at DESC
        ";

        $stmt = $this->conn->prepare($sql);
        if ($from) $stmt->bindParam(':from', $from);
        if ($to)   $stmt->bindParam(':to', $to);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getRevenueThisMonth()
    {
        $sql = "
            SELECT SUM(eod.price * eod.quantity) AS total
            FROM export_orders eo
            JOIN export_order_details eod ON eo.id = eod.export_order_id
            WHERE MONTH(eo.created_at) = MONTH(CURDATE())
              AND YEAR(eo.created_at) = YEAR(CURDATE())
        ";
        $stmt = $this->conn->query($sql);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    public function getImportCountThisMonth()
    {
        $stmt = $this->conn->query("
            SELECT COUNT(*) AS count
            FROM import_orders
            WHERE MONTH(created_at) = MONTH(CURDATE())
              AND YEAR(created_at) = YEAR(CURDATE())
        ");
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    }

    public function getExportCountThisMonth()
    {
        $stmt = $this->conn->query("
            SELECT COUNT(*) AS count
            FROM export_orders
            WHERE MONTH(created_at) = MONTH(CURDATE())
              AND YEAR(created_at) = YEAR(CURDATE())
        ");
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    }

    public function getBestSellingProductThisMonth()
    {
        $stmt = $this->conn->query("
            SELECT p.name, SUM(eod.quantity) AS sold
            FROM export_order_details eod
            JOIN export_orders eo ON eo.id = eod.export_order_id
            JOIN product p ON p.id = eod.product_id
            WHERE MONTH(eo.created_at) = MONTH(CURDATE())
              AND YEAR(eo.created_at) = YEAR(CURDATE())
            GROUP BY p.id
            ORDER BY sold DESC
            LIMIT 1
        ");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getChartDataThisMonth()
    {
        $stmt = $this->conn->query("
            SELECT p.name, SUM(eod.quantity) AS sold
            FROM export_order_details eod
            JOIN export_orders eo ON eo.id = eod.export_order_id
            JOIN product p ON p.id = eod.product_id
            WHERE MONTH(eo.created_at) = MONTH(CURDATE())
              AND YEAR(eo.created_at) = YEAR(CURDATE())
            GROUP BY p.name
            ORDER BY sold DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrderById($id)
    {
        $stmt = $this->conn->prepare("
            SELECT io.*, s.name AS supplier_name, u.username AS user_name
            FROM import_orders io
            JOIN supplier s ON s.id = io.supplier_id
            JOIN users u ON u.id = io.user_id
            WHERE io.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getOrderDetails($orderId)
    {
        $stmt = $this->conn->prepare("
            SELECT iod.*, p.name AS product_name
            FROM import_order_details iod
            JOIN product p ON p.id = iod.product_id
            WHERE iod.import_order_id = ?
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // 🔵 1. Tỉ lệ sản phẩm theo danh mục
    public function getProductQuantityByCategory()
    {
        $stmt = $this->conn->query("
            SELECT c.name AS category, SUM(p.quantity) AS total
            FROM product p
            JOIN category c ON c.id = p.category_id
            GROUP BY c.id
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 🔵 2. Số phiếu xuất theo tháng
    public function getExportOrdersByMonth()
    {
        $stmt = $this->conn->query("
            SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS count
            FROM export_orders
            GROUP BY month
            ORDER BY month ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 🔵 3. Số phiếu nhập theo tháng
    public function getImportOrdersByMonth()
    {
        $stmt = $this->conn->query("
            SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS count
            FROM import_orders
            GROUP BY month
            ORDER BY month ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 🔵 4. Số đơn đặt hàng của khách hàng theo tháng
    public function getCustomerOrdersByMonth()
    {
        $stmt = $this->conn->query("
            SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS count
            FROM customer_orders
            GROUP BY month
            ORDER BY month ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ 5. Thống kê số lượng phiếu xuất của từng sản phẩm trong tháng hiện tại
    public function getExportStatsByProductThisMonth()
{
    $stmt = $this->conn->query("
        SELECT p.name AS product_name, COUNT(DISTINCT eo.id) AS total_quantity
        FROM export_order_details eod
        JOIN export_orders eo ON eo.id = eod.export_order_id
        JOIN product p ON p.id = eod.product_id
        WHERE MONTH(eo.created_at) = MONTH(CURDATE())
          AND YEAR(eo.created_at) = YEAR(CURDATE())
        GROUP BY p.name
        ORDER BY total_quantity DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getImportStatsByProductThisMonth()
{
    $stmt = $this->conn->query("
        SELECT p.name AS product_name, COUNT(DISTINCT io.id) AS total_quantity
        FROM import_order_details iod
        JOIN import_orders io ON io.id = iod.import_order_id
        JOIN product p ON p.id = iod.product_id
        WHERE MONTH(io.created_at) = MONTH(CURDATE())
          AND YEAR(io.created_at) = YEAR(CURDATE())
        GROUP BY p.name
        ORDER BY total_quantity DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
