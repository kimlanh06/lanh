<?php
session_start(); // Bắt đầu session

// Khởi tạo mảng nếu chưa tồn tại
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';
    $index = $_POST['index'] ?? '';
    $productName = trim($_POST['productName'] ?? '');
    $productPrice = $_POST['productPrice'] ?? '';

    // Dữ liệu hợp lệ: tên không rỗng, giá là số không âm
    $isValid = $productName !== '' && is_numeric($productPrice) && $productPrice >= 0;

    if ($action === 'add' && $isValid) {
        // Thêm sản phẩm mới
        $_SESSION['products'][] = ['name' => $productName, 'price' => $productPrice];
    } elseif ($action === 'update' && $isValid && isset($_SESSION['products'][$index])) {
        // Sửa sản phẩm
        $_SESSION['products'][$index] = ['name' => $productName, 'price' => $productPrice];
    } elseif ($action === 'delete' && isset($_SESSION['products'][$index])) {
        // Xóa sản phẩm
        unset($_SESSION['products'][$index]);
    }
}

// Chuyển hướng trở lại trang chính
header("Location: index.php");
exit;