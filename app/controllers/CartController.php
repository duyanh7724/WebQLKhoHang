<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';

class CartController
{
    private $db;
    private $productModel;

    public function __construct()
    {
        $this->db           = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    /**
     * Hiển thị giỏ hàng
     */
    public function index()
    {
        $cart      = $_SESSION['cart'] ?? [];
        $messages  = $_SESSION['cart_msg'] ?? [];
        unset($_SESSION['cart_msg']); // flash

        $viewPath = __DIR__ . '/../views/product/cart.php';
        file_exists($viewPath) ? include $viewPath : exit('Lỗi: Không tìm thấy view cart.php');
    }

    /**
     * Xoá toàn bộ giỏ hàng
     */
    public function clear()
    {
        unset($_SESSION['cart']);
        header('Location: /webbanhang/Cart');
        exit;
    }

    /**
     * Xoá 1 sản phẩm khỏi giỏ
     */
    public function remove($id)
    {
        unset($_SESSION['cart'][$id]);
        header('Location: /webbanhang/Cart');
        exit;
    }

    /**
     * Cập nhật số lượng
     * @param int $id product id
     */
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantity'])) {
            $qty = (int) $_POST['quantity'];

            if (isset($_SESSION['cart'][$id])) {
                // Lấy tồn kho thật
                $product = $this->productModel->getProductById($id);
                if (!$product) {
                    $_SESSION['cart_msg'][] = 'Sản phẩm không tồn tại.';
                } elseif ($qty <= 0) {
                    unset($_SESSION['cart'][$id]);
                } elseif ($qty > $product->quantity) {
                    $_SESSION['cart'][$id]['quantity'] = $product->quantity; // gán max
                    $_SESSION['cart_msg'][]            = 'Số lượng vượt tồn kho, đã đặt về ' . $product->quantity;
                } else {
                    $_SESSION['cart'][$id]['quantity'] = $qty;
                }
            }
        }
        header('Location: /webbanhang/Cart');
        exit;
    }
}
?>