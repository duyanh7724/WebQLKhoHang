<?php
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';
require_once 'app/models/ExportModel.php';
require_once 'app/models/AccountModel.php';

class ProductController
{
    private $productModel;
    private $exportModel;
    private $accountModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
        $this->exportModel  = new ExportModel($this->db);
        $this->accountModel = new AccountModel($this->db);
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        $search       = $_GET['search']    ?? '';
        $category_id  = $_GET['category']  ?? '';
        $sort         = $_GET['sort']      ?? '';

        $categoryModel = new CategoryModel($this->db);
        $categories    = $categoryModel->getAllCategories();
        $products      = $this->productModel->searchProducts($search, $category_id, $sort);

        include 'app/views/product/list.php';
    }

    public function list() { $this->index(); }

    public function add()
    {
        $categories = (new CategoryModel($this->db))->getAllCategories();
        include 'app/views/product/add.php';
    }

    public function scanQR() { include 'app/views/product/scanQR.php'; }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = $_POST['name']        ?? '';
            $description = $_POST['description'] ?? '';
            $price       = $_POST['price']       ?? '';
            $quantity    = $_POST['quantity']    ?? 0;
            $category_id = $_POST['category_id'] ?? null;

            $image = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $image = $this->uploadImage($_FILES['image']);
            } elseif (!empty($_POST['image_qr'])) {
                $image = $_POST['image_qr'];
            }

            $result = $this->productModel->addProduct($name, $description, $price, $quantity, $category_id, $image);

            if (is_array($result)) {
                $errors     = $result;
                $categories = (new CategoryModel($this->db))->getAllCategories();
                include 'app/views/product/add.php';
                return;
            }

            if (isset($_SESSION['user'])) {
                $this->accountModel->logAction(
                    $_SESSION['user']->id,
                    'Thêm sản phẩm',
                    "Thêm sản phẩm mới: $name"
                );
            }

            header('Location: /webbanhang/Product');
        }
    }

    public function show($id)
    {
        $product = $this->productModel->getProductById($id);
        $product ? include 'app/views/product/show.php' : exit('Không thấy sản phẩm.');
    }

    public function edit($id)
    {
        $product    = $this->productModel->getProductById($id);
        $categories = (new CategoryModel($this->db))->getAllCategories();
        $product ? include 'app/views/product/edit.php' : exit('Không thấy sản phẩm.');
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id          = $_POST['id'];
            $name        = $_POST['name'];
            $description = $_POST['description'];
            $price       = $_POST['price'];
            $quantity    = $_POST['quantity'];
            $category_id = $_POST['category_id'];
            $image       = $_POST['existing_image'] ?? '';

            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $image = $this->uploadImage($_FILES['image']);
            }

            $success = $this->productModel->updateProduct($id, $name, $description, $price, $quantity, $category_id, $image);

            if ($success && isset($_SESSION['user'])) {
                $this->accountModel->logAction(
                    $_SESSION['user']->id,
                    'Sửa sản phẩm',
                    "Cập nhật sản phẩm #$id - $name"
                );
            }

            $success ? header('Location: /webbanhang/Product') : exit('Đã xảy ra lỗi khi lưu sản phẩm.');
        }
    }

    public function delete($id)
    {
        if ($this->productModel->deleteProduct($id) && isset($_SESSION['user'])) {
            $this->accountModel->logAction(
                $_SESSION['user']->id,
                'Xoá sản phẩm',
                "Xoá sản phẩm ID #$id"
            );
        }

        header('Location: /webbanhang/Product');
    }

    private function uploadImage($file)
    {
        $dir = 'uploads/';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $target_file   = $dir . time() . '_' . basename($file['name']);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowedExt    = ['jpg', 'jpeg', 'png', 'gif'];
        $check         = getimagesize($file['tmp_name']);

        if ($check === false || $file['size'] > 10 * 1024 * 1024 || !in_array($imageFileType, $allowedExt)) {
            throw new Exception('Lỗi khi kiểm tra hình ảnh.');
        }
        if (!move_uploaded_file($file['tmp_name'], $target_file)) {
            throw new Exception('Lỗi khi upload ảnh.');
        }
        return $target_file;
    }

    public function addToCart($id)
    {
        $product = $this->productModel->getProductById($id);
        if (!$product || $product->quantity <= 0) exit('Không tìm thấy hoặc hết hàng.');

        $_SESSION['cart'] = $_SESSION['cart'] ?? [];
        if (isset($_SESSION['cart'][$id])) {
            if ($_SESSION['cart'][$id]['quantity'] + 1 > $product->quantity) exit('Vượt quá tồn kho.');
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image
            ];
        }
        header('Location: /webbanhang/Product/cart');
    }

    public function cart()
    {
        $cart = $_SESSION['cart'] ?? [];
        include 'app/views/product/cart.php';
    }

    public function confirmOrder()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = $_POST['fullname'];
            $phone = $_POST['phone'];
            $email = $_POST['email'] ?? '';
            $address = $_POST['address'];
            $note = $_POST['note'] ?? '';

            $image = $_FILES['payment_image'] ?? null;
            $imagePath = '';
            if ($image && $image['tmp_name']) {
                $imagePath = 'uploads/' . uniqid() . '_' . basename($image['name']);
                move_uploaded_file($image['tmp_name'], $imagePath);
            }

            $cart = $_SESSION['cart'] ?? [];
            $cartJson = json_encode($cart);

            $this->productModel->saveCustomerOrder($fullname, $phone, $email, $address, $note, $imagePath, $cartJson);

            foreach ($cart as $product_id => $item) {
                $this->productModel->decreaseStock($product_id, $item['quantity']);
            }

            unset($_SESSION['cart']);

            if (isset($_SESSION['user'])) {
                $this->accountModel->logAction(
                    $_SESSION['user']->id,
                    'Đặt hàng (chuyển khoản)',
                    "Khách đặt hàng thành công - tên người nhận: $fullname"
                );
            }

            header('Location: /webbanhang/Product/orderPlaced');
            exit;
        }
    }

    public function orderPlaced()
    {
        include 'app/views/product/orderPlaced.php';
    }

    public function checkout()
    {
        include 'app/views/product/checkout.php';
    }

    public function processCheckout()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_SESSION['cart'])) exit('Giỏ hàng trống.');

            $name    = $_POST['name'];
            $phone   = $_POST['phone'];
            $address = $_POST['address'];
            $user_id = $_SESSION['user']->id ?? null;

            if (!$user_id) exit('Bạn phải đăng nhập để thanh toán.');

            $this->db->beginTransaction();
            try {
                $stmt = $this->db->prepare('
                    INSERT INTO orders (name, phone, address, user_id, created_at)
                    VALUES (:name, :phone, :address, :user_id, NOW())');
                $stmt->execute([
                    'name'    => $name,
                    'phone'   => $phone,
                    'address' => $address,
                    'user_id' => $user_id
                ]);
                $order_id = $this->db->lastInsertId();

                $export_id = $this->exportModel->createOrder($user_id, $name, $phone, $address);

                foreach ($_SESSION['cart'] as $product_id => $item) {
                    $this->db->prepare('
                        INSERT INTO order_details (order_id, product_id, quantity, price)
                        VALUES (:oid, :pid, :qty, :price)')
                        ->execute([
                            'oid'   => $order_id,
                            'pid'   => $product_id,
                            'qty'   => $item['quantity'],
                            'price'=> $item['price']
                        ]);

                    $this->exportModel->addDetail($export_id, $product_id, $item['quantity'], $item['price']);
                }

                $this->db->commit();
                unset($_SESSION['cart']);

                if (isset($_SESSION['user'])) {
                    $this->accountModel->logAction(
                        $_SESSION['user']->id,
                        'Đặt hàng',
                        "Khách đặt hàng từ giỏ hàng - người nhận: $name"
                    );
                }

                header('Location: /webbanhang/Product/orderConfirmation');
            } catch (Exception $e) {
                $this->db->rollBack();
                exit('Lỗi xử lý đơn hàng: ' . $e->getMessage());
            }
        }
    }

    public function orderConfirmation()
    {
        include 'app/views/product/orderConfirmation.php';
    }
}
