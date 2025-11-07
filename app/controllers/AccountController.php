<?php
require_once('app/config/database.php');
require_once('app/models/AccountModel.php');
require_once('app/helpers/SessionHelper.php');

class AccountController {
    private $accountModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->accountModel = new AccountModel($this->db);
    }

    // Hiển thị form đăng ký
    public function register() {
        include_once 'app/views/account/register.php';
    }

    // Hiển thị form đăng nhập
    public function login() {
        include_once 'app/views/account/login.php';
    }

    // Kiểm tra độ mạnh của mật khẩu
    private function isStrongPassword($pw) {
        return strlen($pw) >= 8 &&
               preg_match('/[A-Z]/', $pw) &&
               preg_match('/[a-z]/', $pw) &&
               preg_match('/[0-9]/', $pw) &&
               preg_match('/[^a-zA-Z0-9]/', $pw);
    }

    // Xử lý đăng ký tài khoản mới
    public function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $fullName = $_POST['fullname'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirmpassword'] ?? '';

            $errors = [];

            if (empty($username)) {
                $errors['username'] = "Vui lòng nhập tên đăng nhập!";
            }
            if (empty($fullName)) {
                $errors['fullname'] = "Vui lòng nhập họ tên!";
            }
            if (empty($password)) {
                $errors['password'] = "Vui lòng nhập mật khẩu!";
            } elseif (!$this->isStrongPassword($password)) {
                $errors['password'] = "Mật khẩu phải có ít nhất 8 ký tự, gồm chữ hoa, chữ thường, số và ký tự đặc biệt!";
            }

            if ($password !== $confirmPassword) {
                $errors['confirmPass'] = "Mật khẩu xác nhận không khớp!";
            }

            $account = $this->accountModel->getAccountByUsername($username);
            if ($account) {
                $errors['account'] = "Tài khoản đã tồn tại!";
            }

            if (count($errors) > 0) {
                include_once 'app/views/account/register.php';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                $result = $this->accountModel->save($username, $fullName, $hashedPassword);

                if ($result) {
                    header('Location: /webbanhang/account/login');
                    exit;
                } else {
                    echo "Đăng ký thất bại. Vui lòng thử lại!";
                }
            }
        }
    }

    // Xử lý đăng nhập
    public function checkLogin() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $errorMessage = "Tài khoản không hợp lệ hoặc không tồn tại!";

            if (strlen($password) < 8) {
                $errorMessage = "Mật khẩu phải có ít nhất 8 ký tự!";
                include_once 'app/views/account/checkLogin.php';
                return;
            }

            if (!empty($username) && !empty($password)) {
                $account = $this->accountModel->getAccountByUsername($username);
                if ($account && password_verify($password, $account->password)) {
                    SessionHelper::start();
                    $_SESSION['user'] = $account;

                    // Ghi log đăng nhập với action và detail
                    $this->accountModel->logAction($account->id, 'Đăng nhập', 'Đăng nhập thành công vào hệ thống');

                    header('Location: /webbanhang/product');
                    exit;
                }
            }

            include_once 'app/views/account/checkLogin.php';
        }
    }

    // Đăng xuất
    public function logout() {
        SessionHelper::start();
        if (isset($_SESSION['user'])) {
            $this->accountModel->logAction($_SESSION['user']->id, 'Đăng xuất', 'Người dùng đã đăng xuất');
        }
        SessionHelper::logout();
        header('Location: /webbanhang/product');
        exit;
    }
}
