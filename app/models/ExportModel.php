<?php
class ExportModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // ✅ Tạo phiếu xuất mới
    public function createOrder($userId, $fullname, $phone, $address) {
        $stmt = $this->db->prepare("
            INSERT INTO export_orders (user_id, fullname, phone, address)
            VALUES (:userId, :fullname, :phone, :address)
        ");
        $stmt->execute([
            ':userId'   => $userId,
            ':fullname' => $fullname,
            ':phone'    => $phone,
            ':address'  => $address
        ]);
        return $this->db->lastInsertId();
    }

    // ✅ Thêm chi tiết sản phẩm xuất & cập nhật tồn kho
    public function addDetail($exportOrderId, $productId, $qty, $price) {
        $stmt = $this->db->prepare("
            INSERT INTO export_order_details (export_order_id, product_id, quantity, price)
            VALUES (:oid, :pid, :qty, :price)
        ");
        $stmt->execute([
            ':oid'   => $exportOrderId,
            ':pid'   => $productId,
            ':qty'   => $qty,
            ':price' => $price
        ]);

        $this->db->prepare("
            UPDATE product 
            SET quantity = quantity - :qty 
            WHERE id = :pid AND quantity >= :qty
        ")->execute([':qty' => $qty, ':pid' => $productId]);
    }

    // ✅ Lấy tất cả phiếu xuất
    public function all() {
        $sql = "
            SELECT o.*, u.username 
            FROM export_orders o
            JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_OBJ);
    }

    // ✅ Chi tiết sản phẩm theo ID
    public function getDetails($exportOrderId) {
        $stmt = $this->db->prepare("
            SELECT d.*, p.name AS product_name 
            FROM export_order_details d
            JOIN product p ON d.product_id = p.id
            WHERE d.export_order_id = :id
        ");
        $stmt->execute([':id' => $exportOrderId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // ✅ Tìm phiếu xuất theo ID (đã sửa để lấy fullname người tạo)
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT o.*, u.fullname AS creator_fullname
            FROM export_orders o
            JOIN users u ON o.user_id = u.id
            WHERE o.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // ✅ Cập nhật phiếu xuất
    public function update($id, $fullname, $phone, $address) {
        $stmt = $this->db->prepare("
            UPDATE export_orders
            SET fullname = :fullname, phone = :phone, address = :address
            WHERE id = :id
        ");
        return $stmt->execute([
            ':fullname' => $fullname,
            ':phone'    => $phone,
            ':address'  => $address,
            ':id'       => $id
        ]);
    }

    // ✅ Xoá phiếu xuất và chi tiết
    public function delete($id) {
        $this->db->prepare("DELETE FROM export_order_details WHERE export_order_id = :id")
                 ->execute([':id' => $id]);
        return $this->db->prepare("DELETE FROM export_orders WHERE id = :id")
                        ->execute([':id' => $id]);
    }

    // ✅ Lọc phiếu xuất theo từ khoá và ngày
    public function search($from, $to, $keyword) {
        $sql = "
            SELECT o.*, u.username 
            FROM export_orders o
            JOIN users u ON o.user_id = u.id
            WHERE 1
        ";
        $params = [];

        if (!empty($from)) {
            $sql .= " AND DATE(o.created_at) >= :from";
            $params[':from'] = $from;
        }
        if (!empty($to)) {
            $sql .= " AND DATE(o.created_at) <= :to";
            $params[':to'] = $to;
        }
        if (!empty($keyword)) {
            $sql .= " AND (u.username LIKE :kw OR o.fullname LIKE :kw)";
            $params[':kw'] = "%$keyword%";
        }

        $sql .= " ORDER BY o.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // ✅ Tăng lại số lượng tồn kho khi xoá phiếu xuất
    public function increaseProductQuantity($productId, $qty) {
        $stmt = $this->db->prepare("
            UPDATE product 
            SET quantity = quantity + :qty 
            WHERE id = :pid
        ");
        $stmt->execute([
            ':qty' => $qty,
            ':pid' => $productId
        ]);
    }
}
