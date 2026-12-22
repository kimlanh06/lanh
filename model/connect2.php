<?php
// 1. Kết nối database
$mysqli = new mysqli("localhost", "root", "", "fashion_mylishop2");

// Kiểm tra kết nối
if ($mysqli->connect_error) {
    die("Lỗi kết nối: " . $mysqli->connect_error);
}

// Thiết lập font chữ tiếng Việt
$mysqli->set_charset("utf8mb4");

// 2. Truy vấn danh sách sản phẩm và danh mục
$sql = "SELECT 
            p.id,
            p.name,
            c.name AS category_name,
            p.price,
            p.saleprice,
            p.quantity,
            p.created
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.id ASC";

// 3. Thực thi câu truy vấn
if ($result = $mysqli->query($sql)) {

    if ($result->num_rows > 0) {

        echo "<h2> DANH SÁCH SẢN PHẨM </h2>";

        echo "<table border='1' cellpadding='10'
              cellspacing='0' width='100%'>";

        // Tiêu đề bảng
        echo "<tr>
                <th>ID</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Giá khuyến mãi</th>
                <th>Số lượng</th>
                <th>Ngày tạo</th>
              </tr>";

        // Hiển thị từng dòng dữ liệu
        while ($row = $result->fetch_assoc()) {

            echo "<tr>";

            echo "<td>" . htmlspecialchars($row['id']) . "</td>";

            echo "<td>" . htmlspecialchars($row['name']) . "</td>";

            echo "<td>" . htmlspecialchars($row['category_name'] ?? '') . "</td>";

            echo "<td>" . number_format($row['price']) . " VNĐ</td>";

            echo "<td>" . number_format($row['saleprice']) . " VNĐ</td>";

            echo "<td>" . htmlspecialchars($row['quantity']) . "</td>";

            echo "<td>" . htmlspecialchars($row['created']) . "</td>";

            echo "</tr>";
        }

        echo "</table>";

        // Giải phóng bộ nhớ
        $result->free();

    } else {
        echo "Không tìm thấy sản phẩm nào!";
    }

} else {
    echo "Lỗi truy vấn: " . $mysqli->error;
}

// 4. Đóng kết nối
$mysqli->close();
?>