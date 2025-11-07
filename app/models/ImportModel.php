<?php 
// app/models/ImportModel.php

class ImportModel {
    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    /**
     * Danh sách tất cả phiếu nhập
     */
    public function allOrders(){
        $sql = "
            SELECT 
                io.*,
                s.name      AS supplier_name,
                u.username  AS operator
            FROM import_orders io
            JOIN supplier s ON s.id = io.supplier_id
            JOIN users    u ON u.id = io.user_id
            ORDER BY io.created_at DESC
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * 🔍 Lọc phiếu nhập theo tên & ngày
     */
    public function getFilteredOrders($supplier = '', $from = '', $to = '') {
        $sql = "
            SELECT 
                io.*,
                s.name     AS supplier_name,
                u.username AS operator
            FROM import_orders io
            JOIN supplier s ON s.id = io.supplier_id
            JOIN users    u ON u.id = io.user_id
            WHERE 1
        ";

        $params = [];

        if (!empty($supplier)) {
            $sql .= " AND s.name LIKE :supplier";
            $params[':supplier'] = '%' . $supplier . '%';
        }

        if (!empty($from)) {
            $sql .= " AND io.created_at >= :from";
            $params[':from'] = $from . " 00:00:00";
        }

        if (!empty($to)) {
            $sql .= " AND io.created_at <= :to";
            $params[':to'] = $to . " 23:59:59";
        }

        $sql .= " ORDER BY io.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * 📊 Đếm số phiếu nhập trong tháng hiện tại
     */
    public function countOrdersThisMonth() {
        $sql = "
            SELECT COUNT(*) 
            FROM import_orders 
            WHERE MONTH(created_at) = MONTH(CURDATE())
              AND YEAR(created_at) = YEAR(CURDATE())
        ";
        return (int)$this->db->query($sql)->fetchColumn();
    }

    /**
     * ✅ Lấy chi tiết một phiếu nhập
     */
    public function getOrderDetails($orderId){
        $sql = "
            SELECT 
                d.*,
                p.name AS product_name
            FROM import_order_details d
            JOIN product p 
              ON p.id = d.product_id
            WHERE d.import_order_id = :oid
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':oid' => $orderId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * ✅ Lấy thông tin phiếu nhập theo ID
     */
    public function getOrderById($orderId){
        $sql = "
            SELECT 
                io.*,
                s.name     AS supplier_name,
                u.username AS operator
            FROM import_orders io
            JOIN supplier s ON s.id = io.supplier_id
            JOIN users    u ON u.id = io.user_id
            WHERE io.id = :oid
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':oid' => $orderId]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Tạo phiếu nhập mới, trả về ID vừa tạo
     */
    public function createOrder($supplierId, $userId){
        $stmt = $this->db->prepare("
            INSERT INTO import_orders (supplier_id, user_id, created_at)
            VALUES (:sid, :uid, NOW())
        ");
        $stmt->execute([
            ':sid' => $supplierId,
            ':uid' => $userId
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * Thêm chi tiết vào import_order_details và cập nhật tồn kho
     */
    public function addDetail($orderId, $productId, $qty, $unitPrice){
        // 1) Thêm dòng chi tiết
        $stmt = $this->db->prepare("
            INSERT INTO import_order_details
              (import_order_id, product_id, quantity, unit_price)
            VALUES
              (:oid, :pid, :qty, :up)
        ");
        $stmt->execute([
            ':oid' => $orderId,
            ':pid' => $productId,
            ':qty' => $qty,
            ':up'  => $unitPrice
        ]);

        // 2) Cập nhật tồn kho trong product
        $upd = $this->db->prepare("
            UPDATE product
               SET quantity = quantity + :qty
             WHERE id = :pid
        ");
        $upd->execute([
            ':qty' => $qty,
            ':pid' => $productId
        ]);
    }

    /**
     * Xóa một phiếu nhập (kèm xoá chi tiết)
     */
    public function deleteOrder($orderId){
        $this->db
             ->prepare("DELETE FROM import_order_details WHERE import_order_id = ?")
             ->execute([$orderId]);

        return $this->db
                    ->prepare("DELETE FROM import_orders WHERE id = ?")
                    ->execute([$orderId]);
    }

    /**
     * Xuất CSV danh sách phiếu nhập
     */
    public function exportOrdersCsv(){
        $sql = "
            SELECT 
                io.*,
                s.name      AS supplier_name,
                u.username  AS operator
            FROM import_orders io
            JOIN supplier s ON s.id = io.supplier_id
            JOIN users    u ON u.id = io.user_id
            ORDER BY io.created_at DESC
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_OBJ);
    }
}
