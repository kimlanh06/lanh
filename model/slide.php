
<?php
// ========================================
// BƯỚC 1: KẾT NỐI DATABASE
// ========================================
$conn = mysqli_connect("localhost", "root", "", "fashon_mylishop");

if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");


// ========================================
// BƯỚC 2: TRUY VẤN SELECT
// ========================================
$sql = "SELECT * FROM products";


// ========================================
// BƯỚC 3: THỰC THI CÂU TRUY VẤN
// ========================================
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Lỗi truy vấn: " . mysqli_error($conn));
}


// ========================================
// BƯỚC 4: CHUYỂN DỮ LIỆU SANG MẢNG
// ========================================
$sanpham = [];

while ($row = mysqli_fetch_assoc($result)) {
    $sanpham[] = $row;
}


// Hàm lấy dữ liệu theo danh sách tên cột
function layCot($sp, $danhSachCot) {
    foreach ($danhSachCot as $cot) {
        if (isset($sp[$cot]) && trim((string)$sp[$cot]) !== '') {
            return $sp[$cot];
        }
    }
    return '';
}


// Hàm xử lý hình ảnh
function xuLyHinhAnh($hinh) {
    $hinh = trim($hinh);

    if ($hinh == '') {
        return '';
    }

    if (preg_match('~^(https?://|data:)~i', $hinh)) {
        return $hinh;
    }

    if (strpos($hinh, '/') === 0) {
        return $hinh;
    }

    if (strpos($hinh, 'images/') === 0) {
        return '../' . $hinh;
    }

    return '../images/' . $hinh;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MyLiShop - Fashion Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff;
            font-family: Arial, sans-serif;
            color: #292522;
        }

        /* BANNER */
        #mainSlides {
            margin: 20px 25px 50px;
            border-radius: 12px;
            overflow: hidden;
        }

        #mainSlides .carousel-item {
            height: 480px;
            position: relative;
        }

        #mainSlides .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .slide-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(20,20,20,.75),
                rgba(20,20,20,.15)
            );
        }

        #mainSlides .carousel-caption {
            top: 50%;
            bottom: auto;
            left: 9%;
            right: auto;
            width: 55%;
            transform: translateY(-50%);
            text-align: left;
        }

        .slide-subtitle {
            color: #e8d5bd;
            letter-spacing: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        #mainSlides h2 {
            color: white;
            font-size: 45px;
            font-weight: bold;
            margin: 20px 0;
        }

        #mainSlides p {
            color: white;
            font-size: 16px;
        }

        .slide-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 13px 25px;
            color: #292522;
            background: #e8d5bd;
            text-decoration: none;
            font-weight: bold;
            border-radius: 4px;
        }

        .slide-btn:hover {
            background: white;
            color: #292522;
        }

        /* DANH SÁCH SẢN PHẨM */
        #products {
            padding: 20px 35px 60px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 10px;
            font-size: 30px;
            font-weight: bold;
        }

        .section-description {
            text-align: center;
            color: #888;
            margin-bottom: 35px;
        }

        .product-card {
            height: 100%;
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-6px);
        }

        .product-image {
            width: 100%;
            height: 290px;
            object-fit: cover;
            background: #f5f5f5;
            border-radius: 5px;
        }

        .product-name {
            font-size: 16px;
            font-weight: 600;
            margin-top: 15px;
            min-height: 40px;
        }

        .product-price {
            color: #a36b4e;
            font-size: 17px;
            font-weight: bold;
        }

        .btn-detail {
            display: inline-block;
            text-decoration: none;
            color: white;
            background: #292522;
            padding: 9px 20px;
            border-radius: 3px;
            font-size: 13px;
        }

        .btn-detail:hover {
            background: #a36b4e;
            color: white;
        }

        @media(max-width:768px) {
            #mainSlides {
                margin: 10px;
            }

            #mainSlides .carousel-item {
                height: 330px;
            }

            #mainSlides h2 {
                font-size: 26px;
            }

            #mainSlides p {
                font-size: 12px;
            }

            #products {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<!-- ================================= -->
<!-- PHẦN 1: BANNER SLIDE -->
<!-- ================================= -->

<div id="mainSlides" class="carousel slide carousel-fade"
    data-bs-ride="carousel" data-bs-interval="4000">

    <div class="carousel-indicators">
        <?php for ($i = 0; $i < 3; $i++) { ?>
            <button type="button"
                data-bs-target="#mainSlides"
                data-bs-slide-to="<?php echo $i; ?>"
                class="<?php echo ($i == 0) ? 'active' : ''; ?>"
                aria-label="Slide <?php echo $i + 1; ?>">
            </button>
        <?php } ?>
    </div>

   
<div class="carousel-inner">

    <!-- SLIDE 1 -->
    <div class="carousel-item active">
        <img src="https://www.farnelli.com/cdn/shop/files/asymmetrical-womens-fashion-banner-3.png?v=1773703718&width=2400"
             alt="Fashion Collection">

        <div class="slide-overlay"></div>

        <div class="carousel-caption">
            <span class="slide-subtitle">MYLISHOP COLLECTION</span>
            <h2>Khám phá phong cách của bạn</h2>
            <p>Những thiết kế thời trang mới nhất dành cho bạn.</p>
            <a href="#products" class="slide-btn">MUA SẮM NGAY →</a>
        </div>
    </div>

    <!-- SLIDE 2 -->
    <div class="carousel-item">
        <img src="https://annathomas.com/cdn/shop/files/SS25_Website_Block_A_Hero_FIN_1920x.jpg?v=1742451014"
             alt="Elegant Fashion">

        <div class="slide-overlay"></div>

        <div class="carousel-caption">
            <span class="slide-subtitle">YOUR STYLE</span>
            <h2>Thời trang tạo nên cá tính</h2>
            <p>Tự tin thể hiện phong cách riêng của bạn.</p>
            <a href="#products" class="slide-btn">KHÁM PHÁ NGAY →</a>
        </div>
    </div>

    <!-- SLIDE 3 -->
    <div class="carousel-item">
        <img src="../images/banner/3.jpg" alt="Special Fashion Collection">
             alt="Special Fashion Collection">

        <div class="slide-overlay"></div>

        <div class="carousel-caption">
            <span class="slide-subtitle">SPECIAL COLLECTION</span>
            <h2>Nâng tầm phong cách mỗi ngày</h2>
            <p>Lựa chọn những bộ trang phục phù hợp với bạn.</p>
            <a href="#products" class="slide-btn">XEM SẢN PHẨM →</a>
        </div>
    </div>

</div>


    </div>

    <button class="carousel-control-prev" type="button"
        data-bs-target="#mainSlides" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button"
        data-bs-target="#mainSlides" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>


<!-- ================================= -->
<!-- PHẦN 2: SẢN PHẨM TỪ DATABASE -->
<!-- ================================= -->

<section id="products">

    <h2 class="section-title">SẢN PHẨM NỔI BẬT</h2>

    <p class="section-description">
        Khám phá những sản phẩm thời trang tại MyLiShop
    </p>

    <div class="row g-4">

        <?php if (count($sanpham) > 0) { ?>

            <!-- BƯỚC 5: DUYỆT MẢNG VÀ HIỂN THỊ -->
            <?php foreach ($sanpham as $sp) { ?>

                <?php
                // Tên sản phẩm
                $ten = layCot($sp, [
                    'product_name',
                    'name',
                    'tensp',
                    'ten_sp'
                ]);

                // Giá sản phẩm
                $gia = layCot($sp, [
                    'product_price',
                    'price',
                    'gia'
                ]);

                // Hình ảnh sản phẩm
                $hinh = layCot($sp, [
                    'product_image',
                    'image',
                    'hinhanh',
                    'hinh_anh',
                    'image_url'
                ]);

                $hinh = xuLyHinhAnh($hinh);

                // Mã sản phẩm (nếu có)
                $id = layCot($sp, [
                    'product_id',
                    'id',
                    'id_product'
                ]);
                ?>

                <div class="col-lg-3 col-md-4 col-sm-6">

                    <div class="product-card">

                        <?php if ($hinh != '') { ?>
                            <img
                                src="<?php echo htmlspecialchars($hinh); ?>"
                                class="product-image"
                                alt="<?php echo htmlspecialchars($ten); ?>">
                        <?php } else { ?>
                            <div class="product-image d-flex align-items-center justify-content-center">
                                Chưa có hình ảnh
                            </div>
                        <?php } ?>

                        <h5 class="product-name">
                            <?php echo htmlspecialchars($ten); ?>
                        </h5>

                        <p class="product-price">
                            <?php
                            echo is_numeric($gia)
                                ? number_format((float)$gia)
                                : htmlspecialchars($gia);
                            ?>
                            VNĐ
                        </p>

                        <a href="#"
                            class="btn-detail">
                            XEM CHI TIẾT
                        </a>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p class="text-center text-danger">
                Hiện chưa có sản phẩm nào trong database!
            </p>

        <?php } ?>

    </div>

</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
mysqli_close($conn);
?>
