<?php
class ProductModel
{
    private $conn;
    private $table_name = "product"; // Đã sửa đúng tên bảng

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function all(): array
    {
        $stmt = $this->conn->query("SELECT * FROM {$this->table_name}");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getProducts(): array
    {
        $query = "SELECT p.id, p.name, p.description, p.price, p.quantity, p.image, c.name AS category_name
                  FROM {$this->table_name} p
                  LEFT JOIN category c ON p.category_id = c.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
public function increaseQuantity($productId, $amount) {
    $stmt = $this->conn->prepare("UPDATE product SET quantity = quantity + ? WHERE id = ?");
    return $stmt->execute([$amount, $productId]);
}

    public function getProductById(int $id)
    {
        $query = "SELECT p.*, c.name AS category_name
                  FROM {$this->table_name} p
                  LEFT JOIN category c ON p.category_id = c.id
                  WHERE p.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }


    public function checkProductNameExists(string $name, ?int $excludeId = null): bool
    {
        $query = "SELECT COUNT(*) FROM {$this->table_name} WHERE name = :name";
        if ($excludeId !== null) {
            $query .= " AND id != :excludeId";
        }
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        if ($excludeId !== null) {
            $stmt->bindParam(':excludeId', $excludeId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function checkCategoryExists(int $categoryId): bool
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM category WHERE id = :id");
        $stmt->bindParam(':id', $categoryId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function addProduct($name, $description, $price, $quantity, $category_id, $image)
    {
        $errors = [];
        if (empty($name)) {
            $errors['name'] = 'Tên sản phẩm không được để trống';
        }
        if ($this->checkProductNameExists($name)) {
            $errors['name'] = 'Tên sản phẩm đã tồn tại';
        }
        if (empty($description)) {
            $errors['description'] = 'Mô tả không được để trống';
        }
        if (!is_numeric($price) || $price < 0) {
            $errors['price'] = 'Giá sản phẩm không hợp lệ';
        }
        if (!is_numeric($quantity) || $quantity < 0) {
            $errors['quantity'] = 'Số lượng phải là số nguyên không âm';
        }
        if ($category_id !== null && !$this->checkCategoryExists($category_id)) {
            $errors['category_id'] = 'Danh mục không tồn tại';
        }

        if (count($errors) > 0) {
            return $errors;
        }

        $query = "INSERT INTO {$this->table_name}
                  (name, description, price, quantity, category_id, image)
                  VALUES (:name, :description, :price, :quantity, :category_id, :image)";
        $stmt = $this->conn->prepare($query);

        $name        = htmlspecialchars(strip_tags($name));
        $description = htmlspecialchars(strip_tags($description));
        $price       = htmlspecialchars(strip_tags($price));
        $quantity    = (int) $quantity;
        $category_id = $category_id !== null ? (int) $category_id : null;
        $image       = htmlspecialchars(strip_tags($image));

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
        $stmt->bindParam(':image', $image);

        if ($stmt->execute()) {
            return true;
        } else {
            throw new Exception("Lỗi khi thêm sản phẩm: " . implode(", ", $stmt->errorInfo()));
        }
    }

    public function updateProduct($id, $name, $description, $price, $quantity, $category_id, $image)
    {
        $errors = [];
        if (empty($name)) {
            $errors['name'] = 'Tên sản phẩm không được để trống';
        }
        if ($this->checkProductNameExists($name, $id)) {
            $errors['name'] = 'Tên sản phẩm đã tồn tại';
        }
        if (empty($description)) {
            $errors['description'] = 'Mô tả không được để trống';
        }
        if (!is_numeric($price) || $price < 0) {
            $errors['price'] = 'Giá sản phẩm không hợp lệ';
        }
        if (!is_numeric($quantity) || $quantity < 0) {
            $errors['quantity'] = 'Số lượng phải là số nguyên không âm';
        }
        if ($category_id !== null && !$this->checkCategoryExists($category_id)) {
            $errors['category_id'] = 'Danh mục không tồn tại';
        }

        if (count($errors) > 0) {
            return $errors;
        }

        $query = "UPDATE {$this->table_name}
                  SET name = :name,
                      description = :description,
                      price = :price,
                      quantity = :quantity,
                      category_id = :category_id,
                      image = :image
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $name        = htmlspecialchars(strip_tags($name));
        $description = htmlspecialchars(strip_tags($description));
        $price       = htmlspecialchars(strip_tags($price));
        $quantity    = (int) $quantity;
        $category_id = $category_id !== null ? (int) $category_id : null;
        $image       = htmlspecialchars(strip_tags($image));

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
        $stmt->bindParam(':image', $image);

        if ($stmt->execute()) {
            return true;
        } else {
            throw new Exception("Lỗi khi cập nhật sản phẩm: " . implode(", ", $stmt->errorInfo()));
        }
    }

    public function updateQuantity(int $id, int $quantity): bool
    {
        $product = $this->getProductById($id);
        if (!$product) {
            throw new Exception("Sản phẩm không tồn tại.");
        }
        if ($product->quantity < $quantity) {
            throw new Exception("Số lượng trong kho không đủ (hiện có: {$product->quantity}).");
        }

        $newQuantity = $product->quantity - $quantity;
        $query = "UPDATE {$this->table_name} SET quantity = :quantity WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':quantity', $newQuantity, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        } else {
            throw new Exception("Lỗi khi cập nhật số lượng: " . implode(", ", $stmt->errorInfo()));
        }
    }

    public function deleteProduct($id)
{
    try {
        // Xóa các bản ghi liên quan trong order_details
        $stmt0 = $this->conn->prepare("DELETE FROM order_details WHERE product_id = :id");
        $stmt0->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt0->execute();

        // Xóa liên kết trong export_order_details
        $stmt1 = $this->conn->prepare("DELETE FROM export_order_details WHERE product_id = :id");
        $stmt1->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt1->execute();

        // Cuối cùng xóa sản phẩm
        $stmt2 = $this->conn->prepare("DELETE FROM {$this->table_name} WHERE id = :id");
        $stmt2->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt2->execute();

        return true;
    } catch (PDOException $e) {
        throw new Exception("Lỗi khi xóa sản phẩm: " . $e->getMessage());
    }
}


    public function searchProducts($search = '', $category_id = '', $sort = '')
    {
        $query = "SELECT p.id, p.name, p.description, p.price, p.quantity, p.image, c.name AS category_name
                  FROM {$this->table_name} p
                  LEFT JOIN category c ON p.category_id = c.id
                  WHERE 1 = 1";

        if (!empty($search)) {
            $query .= " AND p.name LIKE :search";
        }
        if (!empty($category_id)) {
            $query .= " AND p.category_id = :category_id";
        }
        if ($sort === 'price_asc') {
            $query .= " ORDER BY p.price ASC";
        } elseif ($sort === 'price_desc') {
            $query .= " ORDER BY p.price DESC";
        }

        $stmt = $this->conn->prepare($query);

        if (!empty($search)) {
            $like = "%{$search}%";
            $stmt->bindParam(':search', $like, PDO::PARAM_STR);
        }
        if (!empty($category_id)) {
            $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    public function saveCustomerOrder($fullname, $phone, $email, $address, $note, $imagePath, $cartJson)
{
    $sql = "INSERT INTO customer_orders (fullname, phone, email, address, note, image_path, cart_data)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$fullname, $phone, $email, $address, $note, $imagePath, $cartJson]);
}
public function decreaseStock($product_id, $quantity)
{
    $stmt = $this->conn->prepare("UPDATE product SET quantity = quantity - ? WHERE id = ?");
    $stmt->execute([$quantity, $product_id]);
}
public function approve($id) {
    $stmt = $this->conn->prepare("UPDATE customer_orders SET approved = 1 WHERE id = ?");
    return $stmt->execute([$id]);
}

}

