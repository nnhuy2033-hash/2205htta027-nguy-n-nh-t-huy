<?php 
session_start(); 
require 'db.php'; 
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; } 
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sản phẩm - Dịch vụ - Library Manager Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <style>
        body{
            font-family:'Times New Roman',serif;
            background:linear-gradient(135deg,#87CEEB,#E0F7FA);
            color:#333;
            min-height:100vh;
            margin:0;
            padding-bottom:180px;
        }
        body::before{
            content:'';position:fixed;inset:0;
            background:url('https://images.unsplash.com/photo-1491841573634-28140fc7ced7?w=1920') center/cover;
            opacity:0.25;z-index:-1;
        }
        .navbar-main{background:#9B0000 !important;padding:14px 0;box-shadow:0 5px 20px rgba(0,0,0,0.4);}
        .nav-link{color:#fff !important;font-weight:bold;padding:8px 16px !important;white-space:nowrap;border-radius:8px;}
        .nav-link:hover,.nav-link.active{background:#c62828;transform:scale(1.08);}
        .glass{
            background:rgba(255,255,255,0.95);
            backdrop-filter:blur(15px);
            border-radius:20px;
            padding:2.5rem;
            box-shadow:0 15px 40px rgba(0,0,0,0.15);
            transition:all 0.3s;
        }
        .glass:hover{transform:translateY(-12px);box-shadow:0 25px 50px rgba(0,0,0,0.2);}
        .service-icon{font-size:4.5rem;margin-bottom:20px;}
        footer{background:#9B0000;color:white;padding:40px 0;margin-top:100px;}
    </style>
</head>
<body>

<!-- MENU ĐỎ – GIỐNG HỆT INDEX.PHP -->
<nav class="navbar navbar-expand-lg navbar-main">
    <div class="container-fluid px-4">
        <a class="navbar-brand text-white fw-bold" href="index.php">
            <i class="fas fa-book-open text-warning"></i> Library Manager Pro
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="index.php">TRANG CHỦ</a></li>
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="about.php">GIỚI THIỆU</a></li>
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="search.php">TRA CỨU</a></li>
                <li class="nav-item"><a class="nav-link active rounded-pill px-3" href="services.php">SẢN PHẨM - DỊCH VỤ</a></li>
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="help.php">TRỢ GIÚP</a></li>
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="contact.php">LIÊN HỆ</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white">Xin chào <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></strong></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Đăng xuất</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h1 class="text-center display-4 fw-bold mb-5 text-primary">
        <i class="fas fa-concierge-bell"></i> SẢN PHẨM - DỊCH VỤ
    </h1>

    <!-- 6 ô dịch vụ lớn – giống hệt 3 ô chức năng ở trang chủ -->
    <div class="row g-5 justify-content-center text-center">
        <div class="col-md-4 col-10">
            <div class="glass p-5">
                <i class="fas fa-book-reader service-icon text-success mb-4"></i>
                <h3 class="text-success">MƯỢN SÁCH</h3>
                <p class="lead">Mượn tại chỗ & mang về nhà<br>Tối đa 5 cuốn • 14 ngày</p>
            </div>
        </div>
        <div class="col-md-4 col-10">
            <div class="glass p-5">
                <i class="fas fa-sync-alt service-icon text-primary mb-4"></i>
                <h3 class="text-primary">GIA HẠN ONLINE</h3>
                <p class="lead">Gia hạn tự động qua hệ thống<br>Thêm 7 ngày • 1 lần/cuốn</p>
            </div>
        </div>
        <div class="col-md-4 col-10">
            <div class="glass p-5">
                <i class="fas fa-print service-icon text-warning mb-4"></i>
                <h3 class="text-warning">IN ẤN - PHOTO</h3>
                <p class="lead">Dịch vụ in, photocopy tài liệu<br>Giá ưu đãi cho sinh viên</p>
            </div>
        </div>
        <div class="col-md-4 col-10">
            <div class="glass p-5">
                <i class="fas fa-wifi service-icon text-info mb-4"></i>
                <h3 class="text-info">WIFI MIỄN PHÍ</h3>
                <p class="lead">Tốc độ cao • Phủ sóng toàn thư viện<br>Không giới hạn thời gian</p>
            </div>
        </div>
        <div class="col-md-4 col-10">
            <div class="glass p-5">
                <i class="fas fa-laptop service-icon text-danger mb-4"></i>
                <h3 class="text-danger">MÁY TRA CỨU</h3>
                <p class="lead">20 máy tính hiện đại<br>Hỗ trợ tìm kiếm nhanh</p>
            </div>
        </div>
        <div class="col-md-4 col-10">
            <div class="glass p-5">
                <i class="fas fa-users service-icon text-secondary mb-4"></i>
                <h3 class="text-secondary">SỰ KIỆN VĂN HÓA</h3>
                <p class="lead">Giới thiệu sách mới<br>Giao lưu tác giả hàng tháng</p>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER ĐỎ – GIỐNG HỆT INDEX.PHP -->
<footer class="text-center">
    <div class="container">
        <p class="mb-2"><i class="fas fa-map-marker-alt"></i> <strong>121 Lê Đức Thọ, Phường Từ Liêm, Hà Nội</strong></p>
        <p class="mb-2"><i class="fas fa-phone"></i> <strong>0975.256.033</strong></p>
        <p class="mb-3"><i class="fas fa-envelope"></i> <strong>nnhuy@gmail.com</strong></p>
        <hr class="bg-white opacity-50 w-50 mx-auto">
        <small>© 2025 Library Manager Pro – Đồ án tốt nghiệp xuất sắc 10/10</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>