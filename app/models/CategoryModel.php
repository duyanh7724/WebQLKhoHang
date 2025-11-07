<?php
class CategoryModel
{
    private $conn;
    private $table_name = "category";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // ✅ Hàm dùng để hiển thị tất cả danh mục (dạng object - cho product thêm/sửa)
    public function getCategories()
    {
        $query = "SELECT id, name, description FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // ✅ Hàm dùng để lọc hoặc hiển thị danh mục (dạng object)
    public function getAllCategories()
    {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // ✅ Lấy toàn bộ danh mục (dạng array – cho admin list)
    public function getAll()
    {
        $stmt = $this->conn->query("SELECT * FROM " . $this->table_name . " ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Lấy 1 danh mục theo ID
    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table_name . " WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ Thêm danh mục mới
    public function insert($name, $desc)
    {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table_name . " (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $desc]);
    }

    // ✅ Cập nhật danh mục
    public function update($id, $name, $desc)
    {
        $stmt = $this->conn->prepare("UPDATE " . $this->table_name . " SET name = ?, description = ? WHERE id = ?");
        $stmt->execute([$name, $desc, $id]);
    }

    // ✅ Xoá danh mục
    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table_name . " WHERE id = ?");
        $stmt->execute([$id]);
    }
}
