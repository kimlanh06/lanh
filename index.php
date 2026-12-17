<?php
session_start(); // Phải đặt trước mọi nội dung HTML

$products = $_SESSION['products'] ?? [];

// Kiểm tra xem có đang sửa sản phẩm nào không (index.php?edit=0)
$editIndex = $_GET['edit'] ?? null;
$isEditing = $editIndex !== null && isset($products[$editIndex]);
$editName = $isEditing ? $products[$editIndex]['name'] : '';
$editPrice = $isEditing ? $products[$editIndex]['price'] : '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
</head>
<body>
    <h1><?= $isEditing ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới' ?></h1>

    <form action="process.php" method="post">
        <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'add' ?>">
        <?php if ($isEditing): ?>
            <input type="hidden" name="index" value="<?= htmlspecialchars($editIndex) ?>">
        <?php endif; ?>

        <label for="productName">Tên sản phẩm:</label>
        <input type="text" id="productName" name="productName"
               value="<?= htmlspecialchars($editName) ?>" required>

        <label for="productPrice">Giá sản phẩm:</label>
        <input type="number" id="productPrice" name="productPrice" min="0"
               value="<?= htmlspecialchars($editPrice) ?>" required>

        <button type="submit"><?= $isEditing ? 'Cập nhật' : 'Thêm sản phẩm' ?></button>
        <?php if ($isEditing): ?>
            <a href="index.php">Hủy</a>
        <?php endif; ?>
    </form>

    <div id="productList">
        <h2>Danh sách sản phẩm</h2>
        <ul>
            <?php if (empty($products)): ?>
                <li>Chưa có sản phẩm nào.</li>
            <?php else: ?>
                <?php foreach ($products as $index => $product): ?>
                    <li>
                        <?= htmlspecialchars($product['name']) ?> -
                        <?= htmlspecialchars($product['price']) ?> VNĐ

                        <a href="index.php?edit=<?= $index ?>">Sửa</a>

                        <form action="process.php" method="post" style="display:inline"
                              onsubmit="return confirm('Bạn có chắc muốn xóa?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="index" value="<?= $index ?>">
                            <button type="submit">Xóa</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</body>
</html>