<?php
session_start();
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>The Coffee House</title>

<style>
* { box-sizing: border-box; font-family: Arial, Helvetica, sans-serif; }
body { margin: 0; background: #fff; }

/* ===== HEADER ===== */
header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 60px;
    background: #111;
    color: #fff;
}

header h2 {
    margin: 0;
    font-weight: bold;
    letter-spacing: 1px;
    color: #f2c94c;
}

nav a {
    margin: 0 14px;
    text-decoration: none;
    color: #e0e0e0;
    font-weight: 500;
}

nav a:hover {
    color: #f2c94c;
}

/* AUTH BUTTON */
.auth a {
    margin-left: 12px;
    padding: 8px 18px;
    border-radius: 20px;
    background: #f2c94c;
    color: #000;
    font-weight: bold;
    text-decoration: none;
}

.auth a:hover {
    background: #f2994a;
}

/* ===== MAIN ===== */
.container {
    width: 90%;
    margin: 50px auto;
}

/* ===== GRID ===== */
.home-grid {
    display: grid;
    grid-template-columns: 1.3fr 1fr;
    gap: 40px;
}

.section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-title h3 {
    font-size: 28px;
    margin-bottom: 20px;
}

.section-title a {
    text-decoration: none;
    color: #000;
    font-weight: bold;
}

/* ===== PRODUCTS ===== */
.section h2 {
    font-size: 28px;
    margin-bottom: 20px;
}

.products {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-bottom: 50px;
}

.product {
    border-radius: 16px;
    overflow: hidden;
    background: #f7f7f7;
}

.product img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.product-info {
    padding: 16px;
}

.product-info h3 {
    margin: 0 0 6px;
}

.product-info p {
    margin: 0;
    font-size: 14px;
    color: #555;
}

/* ===== INSTAGRAM ===== */
.insta-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-top: 20px;
}

.insta-grid img {
    width: 100%;
    border-radius: 16px;
    height: 200px;
    object-fit: cover;
}

/* ===== NEWS ===== */
.news-box {
    background: #fff5e6;
    border-radius: 20px;
    padding: 20px;
}

.news-box img {
    width: 100%;
    border-radius: 16px;
}

.news-box h4 {
    margin: 16px 0 10px;
    font-size: 20px;
}

.news-box p {
    font-size: 14px;
    line-height: 1.6;
}

/* ===== FOOTER ===== */
footer {
    background: #000;
    color: #fff;
    padding: 50px 60px;
    margin-top: 80px;
}

.footer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 40px;
}

footer h4 { color: #f2994a; }

footer a {
    display: block;
    color: #fff;
    text-decoration: none;
    margin: 6px 0;
    font-size: 14px;
}

.footer-bottom {
    text-align: center;
    margin-top: 30px;
    font-size: 14px;

color: #aaa;
}
</style>
</head>

<body>

<!-- ===== HEADER ===== -->
<header>
    <h2>THE COFFEE HOUSE</h2>

    <nav>
        <a href="#">Trang chủ</a>
        <a href="#">Tin tức</a>
        <a href="#">Cửa hàng</a>
        <a href="#">Liên hệ</a>
    </nav>

    <div class="auth">
        <?php if ($user): ?>
            <a href="../views/auth/logout.php">Đăng xuất</a>
        <?php else: ?>
            <a href="../views/auth/login.php">Đăng nhập</a>
            <a href="../views/auth/register.php">Đăng ký</a>
        <?php endif; ?>
    </div>
</header>

<!-- ===== CONTENT ===== -->
<div class="container">

    <div class="home-grid">

        <!-- LEFT -->
        <div>

            <!-- PRODUCTS -->
            <div class="section">
                <h2>Sản phẩm nổi bật</h2>

                <div class="products">
                    <div class="product">
                        <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348">
                        <div class="product-info">
                            <h3>Espresso</h3>
                            <p>Đậm đà – nguyên chất</p>
                        </div>
                    </div>

                    <div class="product">
                        <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93">
                        <div class="product-info">
                            <h3>Cappuccino</h3>
                            <p>Béo nhẹ – thơm sữa</p>
                        </div>
                    </div>

                    <div class="product">
                        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085">
                        <div class="product-info">
                            <h3>Latte</h3>
                            <p>Êm dịu – dễ uống</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- INSTAGRAM (ĐÃ ĐƯA XUỐNG DƯỚI) -->
            <div>
                <div class="section-title">
                    <h3>INSTAGRAM</h3>
                    <a href="#">FOLLOW NGAY →</a>
                </div>

                <div class="insta-grid">
                    <img src="https://picsum.photos/400/400?1">
                    <img src="https://picsum.photos/400/400?2">
                    <img src="https://picsum.photos/400/400?3">
                    <img src="https://picsum.photos/400/400?4">
                    <img src="https://picsum.photos/400/400?5">
                    <img src="https://picsum.photos/400/400?6">
                </div>
            </div>

        </div>

        <!-- RIGHT: NEWS -->
        <div>
            <div class="section-title">
                <h3>NEWS</h3>
                <a href="#">XEM THÊM →</a>
            </div>

            <div class="news-box">
                <img src="https://picsum.photos/600/400?coffee">
                <h4>Bắt gặp Sài Gòn xưa trong món uống hiện đại</h4>
                <p>
                    Dẫu qua bao lớp sóng thời gian, người ta vẫn có thể tìm lại
                    những dấu ấn thân quen của một Sài Gòn xưa qua từng món uống...
                </p>
            </div>
        </div>

    </div>
</div>

<!-- ===== FOOTER ===== -->
<footer>
    <div class="footer-grid">
        <div>
            <h4>GIỚI THIỆU</h4>
            <a href="#">Về chúng tôi</a>
            <a href="#">Sản phẩm</a>
            <a href="#">Khuyến mãi</a>
            <a href="#">Cửa hàng</a>
        </div>

        <div>
            <h4>ĐIỀU KHOẢN</h4>
            <a href="#">Điều khoản sử dụng</a>
            <a href="#">Chính sách bảo mật</a>
            <a href="#">Hướng dẫn xuất hóa đơn</a>
        </div>

        <div>
            <h4>LIÊN HỆ</h4>
            <p>VP: Tầng 6, Tòa nhà Toyota</p>
            <p>Đặt hàng: 1800 6936</p>
            <p>Email: support@thecoffeehouse.vn</p>
        </div>

        <div>
            <h4>THE COFFEE HOUSE</h4>
            <p>FOLLOW US</p>
            <p>Facebook · Instagram · Youtube</p>
        </div>
    </div>

    <div class="footer-bottom">
        © 2025 THE COFFEE HOUSE
    </div>
</footer>

</body>
</html>
