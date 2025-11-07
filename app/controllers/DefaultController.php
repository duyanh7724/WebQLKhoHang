<?php
// app/controllers/DefaultController.php

class DefaultController
{
    public function index()
    {
        // Nếu đã ở đúng trang stats/index rồi thì không redirect nữa
        $controller = $_GET['controller'] ?? '';
        $action     = $_GET['action'] ?? '';

        if ($controller === 'stats' && ($action === 'index' || $action === '')) {
            echo "Trang mặc định: Thống kê kho hàng";
            return;
        }

        // Ngược lại, chuyển hướng đến trang thống kê
        header("Location: index.php?controller=stats&action=index");
        exit;
    }
}
