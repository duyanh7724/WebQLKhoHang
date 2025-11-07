<?php
class SupplierModel {
    private $db;
    private $table = 'supplier';

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Đếm tổng số nhà cung cấp
     */
    public function count(): int {
        $sql  = "SELECT COUNT(*) AS cnt FROM {$this->table}";
        $stmt = $this->db->query($sql);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($row['cnt'] ?? 0);
    }

    /**
     * Lấy danh sách nhà cung cấp, có hỗ trợ phân trang
     * @param int|null $limit  Số bản ghi lấy về
     * @param int|null $offset Bỏ qua bao nhiêu bản ghi
     */
    public function getAll(int $limit = null, int $offset = null): array {
        $sql = "SELECT * FROM {$this->table}";
        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT :offset, :limit";
        }
        $stmt = $this->db->prepare($sql);
        if ($limit !== null && $offset !== null) {
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Tìm kiếm nhà cung cấp theo mã hoặc tên
     * @param string $keyword
     */
    public function search(string $keyword): array {
        $sql = "SELECT * FROM {$this->table}
                WHERE code LIKE :kw OR name LIKE :kw";
        $stmt = $this->db->prepare($sql);
        $like = '%' . $keyword . '%';
        $stmt->bindValue(':kw', $like, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Lấy hết (không phân trang)
     */
    public function all(): array {
        return $this->getAll();
    }

    /**
     * Tìm 1 nhà cung cấp theo ID
     */
    public function find(int $id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Thêm mới, trả về lastInsertId
     */
    public function create(string $code, string $name, string $phone, string $address): int {
        $sql = "INSERT INTO {$this->table} (code, name, phone, address)
                VALUES (:code, :name, :phone, :address)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':code'    => $code,
            ':name'    => $name,
            ':phone'   => $phone,
            ':address' => $address,
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Cập nhật
     */
    public function update(int $id, string $code, string $name, string $phone, string $address): bool {
        $sql = "UPDATE {$this->table}
                SET code = :code,
                    name = :name,
                    phone = :phone,
                    address = :address
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':code'    => $code,
            ':name'    => $name,
            ':phone'   => $phone,
            ':address' => $address,
            ':id'      => $id,
        ]);
    }

    /**
     * Xóa
     */
    public function delete(int $id): bool {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Xuất CSV (nếu muốn gọi trực tiếp)
     */
    public function exportCsv(string $filename = 'suppliers.csv') {
        header('Content-Type: text/csv; charset=UTF-8');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        $out = fopen('php://output', 'w');
        // Header
        fputcsv($out, ['ID', 'Mã', 'Tên', 'SĐT', 'Địa chỉ']);
        // Data
        foreach ($this->all() as $s) {
            fputcsv($out, [
                $s->id,
                $s->code,
                $s->name,
                $s->phone,
                $s->address
            ]);
        }
        fclose($out);
        exit;
    }
}
