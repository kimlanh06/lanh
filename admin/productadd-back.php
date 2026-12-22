
<?php
require_once('../model/connect.php');

if (isset($_POST['addProduct'])) {

    // 1. Lấy dữ liệu từ form
    $namePr = $_POST['txtName'];
    $categoryPr = $_POST['category'];
    $pricePr = $_POST['txtPrice'];
    $salePricePr = $_POST['txtSalePrice'];
    $quantityPr = $_POST['txtNumber'];
    $keywordPr = $_POST['txtKeyword'] ?? '';
    $descriptPr = $_POST['txtDescript'] ?? '';
    $status = 0;

    // 2. Kiểm tra hình ảnh
    if (
        !isset($_FILES['FileImage']) ||
        $_FILES['FileImage']['error'] != UPLOAD_ERR_OK
    ) {
        die('Vui lòng chọn hình ảnh sản phẩm!');
    }

    $imageFile = $_FILES['FileImage'];
    $check = getimagesize($imageFile['tmp_name']);

    if ($check === false) {
        die('File bạn chọn không phải hình ảnh!');
    }

    // 3. Lưu hình ảnh vào thư mục images
    $uploadDir = '../images/';

    $imageName = time() . '_' . basename($imageFile['name']);
    $targetFile = $uploadDir . $imageName;

    if (!move_uploaded_file($imageFile['tmp_name'], $targetFile)) {
        die('Không thể tải hình ảnh lên!');
    }

    // Đường dẫn lưu vào MySQL
    $image = 'images/' . $imageName;

    // 4. Thêm sản phẩm vào MySQL
    $sql = "INSERT INTO products
    (name, category_id, image, description, price, saleprice,
    created, quantity, keyword, status)
    VALUES (?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die('Lỗi truy vấn: ' . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sissddisi",
        $namePr,
        $categoryPr,
        $image,
        $descriptPr,
        $pricePr,
        $salePricePr,
        $quantityPr,
        $keywordPr,
        $status
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
            alert('Thêm sản phẩm thành công!');
            window.location.href = 'product-add.php';
        </script>";
    } else {
        echo "Thêm sản phẩm thất bại: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}
?>
