<?php
class CustomerOrderModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // 🔄 Lấy toàn bộ đơn đặt hàng (mới nhất trước)
    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM customer_orders ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // 🔍 Lấy đơn theo ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM customer_orders WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // ❌ Xoá đơn hàng
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM customer_orders WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // ✏️ Cập nhật thông tin đơn hàng
    public function update($id, $fullname, $phone, $email, $address, $note) {
        $stmt = $this->conn->prepare("
            UPDATE customer_orders 
            SET fullname = ?, phone = ?, email = ?, address = ?, note = ? 
            WHERE id = ?
        ");
        return $stmt->execute([$fullname, $phone, $email, $address, $note, $id]);
    }

    // 📅 Lọc theo tháng + năm
    public function getByMonth($month, $year) {
        $stmt = $this->conn->prepare("
            SELECT * FROM customer_orders 
            WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$month, $year]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // 📌 Lọc wrapper
    public function filterByMonthYear($month, $year) {
        return $this->getByMonth($month, $year);
    }

    // 🔎 Tìm kiếm theo từ khoá (Tên / SĐT / Email)
    public function search($keyword) {
        $keyword = "%$keyword%";
        $stmt = $this->conn->prepare("
            SELECT * FROM customer_orders 
            WHERE fullname LIKE ? OR phone LIKE ? OR email LIKE ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$keyword, $keyword, $keyword]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // ✅ Duyệt đơn
    public function approve($id) {
        $stmt = $this->conn->prepare("UPDATE customer_orders SET approved = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }
    // ✅ Xoá đơn chưa được duyệt sau 24h
public function deleteExpiredUnapproved() {
    $stmt = $this->conn->prepare("
        DELETE FROM customer_orders 
        WHERE approved = 0 AND created_at < NOW() - INTERVAL 24 HOUR
    ");
    return $stmt->execute();
}

}
