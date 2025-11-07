<?php
class AccountModel
{
    private $conn;
    private $table_name = "users";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // 🔍 Lấy tài khoản theo tên đăng nhập
    public function getAccountByUsername($username)
    {
        $query = "SELECT * FROM users WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // 📂 Lưu tài khoản mới
    public function save($username, $fullname, $password, $role = 'user')
    {
        $query = "INSERT INTO " . $this->table_name . " (username, fullname, password, role, created_at)
                  VALUES (:username, :fullname, :password, :role, NOW())";

        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $username = htmlspecialchars(strip_tags($username));
        $fullname = htmlspecialchars(strip_tags($fullname));
        $role     = htmlspecialchars(strip_tags($role));

        // Gán dữ liệu
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':fullname', $fullname);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':role', $role);

        return $stmt->execute();
    }

    // 📋 Lấy danh sách người dùng (có tìm kiếm theo tên)
    public function getAllUsers($keyword = '')
    {
        $sql = "SELECT * FROM users WHERE fullname LIKE :kw";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':kw' => "%$keyword%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ❌ Xoá người dùng
    public function deleteUser($id) {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    // 📖 Lấy lịch sử đăng nhập + hành động (có cột action, detail)
    public function getLoginHistory($userId) {
        $stmt = $this->conn->prepare("
            SELECT time, ip_address, action, detail 
            FROM login_log 
            WHERE user_id = :id 
            ORDER BY time DESC
        ");
        $stmt->execute([':id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 🔍 Lấy người dùng theo ID
    public function getUserById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 🛠️ Cập nhật thông tin người dùng
    public function updateUser($id, $fullname, $password)
    {
        $stmt = $this->conn->prepare("
            UPDATE users SET fullname = :fullname, password = :password WHERE id = :id
        ");
        $stmt->execute([
            ':fullname' => $fullname,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':id'       => $id
        ]);
    }

    // 🧾 Ghi log hành động của user vào bảng login_log (có thêm action & detail)
    public function logAction($userId, $action = 'Truy cập hệ thống', $detail = '') {
        $stmt = $this->conn->prepare("
            INSERT INTO login_log (user_id, time, ip_address, action, detail)
            VALUES (:uid, NOW(), :ip, :action, :detail)
        ");
        $stmt->execute([
            ':uid' => $userId,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            ':action' => $action,
            ':detail' => $detail
        ]);
    }
}
