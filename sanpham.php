<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
</head>
<body>
    
<?php
$file = "sanpham.json";

// Dữ liệu sản phẩm ban đầu
$sanpham = array(
    array(
        "id" => 1,
        "ten" => "Áo dài đỏ",
        "gia" => 122000,
        "hinh" => "https://aodaiemkim.com/cdn/shop/files/F0C3393D-6FAF-406A-9A19-4B2FFDE7C488.jpg?v=1700333950&width=1445"
    ),
    array(
        "id" => 2,
        "ten" => "Áo dài trắng",
        "gia" => 400000,
        "hinh" => "https://bizweb.dktcdn.net/100/415/253/products/msg-787166635-12577.jpg?v=1703577072157"
    ),
    array(
        "id" => 3,
        "ten" => "Áo dài xanh",
        "gia" => 350000,
        "hinh" => "https://i.pinimg.com/originals/e1/0d/3b/e10d3b1f3f48b9a8aaf3da756eb8044a.jpg"
    ),
    array(
        "id" => 4,
        "ten" => "Áo dài hiện đại",
        "gia" => 564000,
        "hinh" => "https://cdn.hstatic.net/products/200000846157/dsc04654-compressed_dcc28d8908654847acb719a5663e0903.jpg"
    )
);
if (!file_exists($file)) {
    file_put_contents($file, json_encode($sanpham));
}
$sanpham = json_decode(file_get_contents($file), true);

// Hàm lưu dữ liệu
function luuSanPham($sanpham, $file) {
    file_put_contents($file, json_encode($sanpham));
}
$sua = null;

if (isset($_GET['sua'])) {
    foreach ($sanpham as $sp) {
        if ($sp['id'] == $_GET['sua']) {
            $sua = $sp;
            break;
        }
    }
}

// XỬ LÝ THÊM
if (isset($_POST['them'])) {

    $id = 1;

    foreach ($sanpham as $sp) {
        if ($sp['id'] >= $id) {
            $id = $sp['id'] + 1;
        }
    }

    $sanpham[] = array(
        "id" => $id,
        "ten" => $_POST['ten'],
        "gia" => $_POST['gia'],
        "hinh" => $_POST['hinh']
    );

    luuSanPham($sanpham, $file);

    header("Location: sanpham.php");
    exit();
}

// XỬ LÝ SỬA
if (isset($_POST['capnhat'])) {

    foreach ($sanpham as &$sp) {

        if ($sp['id'] == $_POST['id']) {

            $sp['ten'] = $_POST['ten'];
            $sp['gia'] = $_POST['gia'];
            $sp['hinh'] = $_POST['hinh'];

            break;
        }
    }

    unset($sp);

    luuSanPham($sanpham, $file);

    header("Location: sanpham.php");
    exit();
}

// XỬ LÝ XÓA
if (isset($_POST['xoa'])) {

    foreach ($sanpham as $key => $sp) {

        if ($sp['id'] == $_POST['id']) {
            unset($sanpham[$key]);
            break;
        }
    }

    $sanpham = array_values($sanpham);

    luuSanPham($sanpham, $file);

    header("Location: sanpham.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>

    <style>
        body {
            font-family: Arial;
            margin: 30px;
        }

        .form {
            width: 350px;
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 30px;
        }

        input {
            width: 95%;
            padding: 8px;
            margin: 8px 0;
        }

        button {
            padding: 8px 12px;
            border: none;
            cursor: pointer;
            color: white;
        }

        .them {
            background: green;
        }

        .sua {
            background: orange;
        }

        .xoa {
            background: red;
        }

        .sanpham {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            width: 160px;
            border: 1px solid #ddd;
            padding: 5px;
            text-align: center;
        }

        .card img {
            width: 150px;
            height: 220px;
            object-fit: cover;
        }

        .gia {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

<h2>QUẢN LÝ SẢN PHẨM</h2>

<!-- FORM THÊM VÀ SỬA -->
<div class="form">

    <?php if ($sua != null) { ?>

        <h3>Sửa sản phẩm</h3>

    <?php } else { ?>

        <h3>Thêm sản phẩm</h3>

    <?php } ?>

    <form method="POST">

        <?php if ($sua != null) { ?>

            <input type="hidden" name="id"
                   value="<?php echo $sua['id']; ?>">

        <?php } ?>

        <label>Tên sản phẩm:</label>

        <input type="text" name="ten"
               value="<?php echo htmlspecialchars($sua['ten'] ?? ''); ?>"
               required>

        <label>Giá sản phẩm:</label>

        <input type="number" name="gia"
               value="<?php echo htmlspecialchars($sua['gia'] ?? ''); ?>"
               min="0" required>

        <label>Link hình ảnh:</label>

        <input type="text" name="hinh"
               value="<?php echo htmlspecialchars($sua['hinh'] ?? ''); ?>"
               required>

        <?php if ($sua != null) { ?>

            <button type="submit" name="capnhat" class="sua">
                Cập nhật
            </button>

            <a href="sanpham.php">Hủy</a>

        <?php } else { ?>

            <button type="submit" name="them" class="them">
                Thêm sản phẩm
            </button>

        <?php } ?>

    </form>

</div>

<!-- DANH SÁCH SẢN PHẨM -->
<h3>Sản phẩm bán chạy</h3>

<div class="sanpham">

    <?php foreach ($sanpham as $sp) { ?>

        <div class="card">

            <img src="<?php echo htmlspecialchars($sp['hinh']); ?>">

            <p>
                <?php echo htmlspecialchars($sp['ten']); ?>
            </p>

            <p class="gia">
                <?php echo number_format($sp['gia']); ?>đ
            </p>

            <!-- NÚT SỬA -->
            <a href="sanpham.php?sua=<?php echo $sp['id']; ?>">
                <button type="button" class="sua">Sửa</button>
            </a>

            <!-- NÚT XÓA -->
            <form method="POST"
                  onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">

                <input type="hidden" name="id"
                       value="<?php echo $sp['id']; ?>">

                <button type="submit" name="xoa" class="xoa">
                    Xóa
                </button>

            </form>

        </div>

    <?php } ?>

</div>

</body>
</html>

</body>
</html>