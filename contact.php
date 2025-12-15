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
    <title>Liên hệ - Library Manager Pro</title>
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
        .glass:hover{transform:translateY(-10px);}
        .contact-card{
            background:rgba(255,255,255,0.97);
            border-left:6px solid #9B0000;
            padding:2rem;
            border-radius:15px;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
        }
        footer{background:#9B0000;color:white;padding:40px 0;margin-top:100px;}
        .icon-big{font-size:4rem;}
    </style>
</head>
<body>

<!-- MENU ĐỎ ĐẸP – GIỐNG HỆT INDEX.PHP -->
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
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="services.php">SẢN PHẨM - DỊCH VỤ</a></li>
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="help.php">TRỢ GIÚP</a></li>
                <li class="nav-item"><a class="nav-link active rounded-pill px-3" href="contact.php">LIÊN HỆ</a></li>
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
        <i class="fas fa-headset"></i> LIÊN HỆ VỚI CHÚNG TÔI
    </h1>

    <div class="row g-5 justify-content-center">
        <!-- Địa chỉ -->
        <div class="col-md-5">
            <div class="contact-card text-center">
                <i class="fas fa-map-marker-alt icon-big text-danger mb-3"></i>
                <h4 class="text-danger fw-bold">ĐỊA CHỈ THƯ VIỆN</h4>
                <hr class="w-50 mx-auto">
                <p class="lead mt-3">
                    <strong>121 Lê Đức Thọ</strong><br>
                    Phường Từ Liêm, Quận Nam Từ Liêm<br>
                    Thành phố Hà Nội
                </p>
            </div>
        </div>

        <!-- Thông tin liên hệ -->
        <div class="col-md-5">
            <div class="contact-card">
                <h4 class="text-center text-danger fw-bold mb-4"><i class="fas fa-phone-volume"></i> THÔNG TIN LIÊN HỆ</h4>
                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fas fa-phone fa-2x text-success"></i>
                            <div>
                                <strong>Điện thoại cố định:</strong><br>
                                <span class="fs-5">024.3839.5678</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fas fa-mobile-alt fa-2x text-primary"></i>
                            <div>
                                <strong>Hotline (24/7):</strong><br>
                                <span class="fs-5 text-primary fw-bold">0975.256.033</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fas fa-envelope fa-2x text-warning"></i>
                            <div>
                                <strong>Email:</strong><br>
                                <a href="mailto:nnhuy@gmail.com" class="fs-5 text-decoration-none">nnhuy@gmail.com</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fas fa-clock fa-2x text-info"></i>
                            <div>
                                <strong>Giờ mở cửa:</strong><br>
                                Thứ 2 → Thứ 6: <strong>7h30 - 17h00</strong><br>
                                Thứ 7: <strong>8h00 - 12h00</strong><br>
                                Chủ nhật: <strong>Nghỉ</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bản đồ nhỏ (tùy chọn) -->
    <div class="text-center mt-5">
        <div class="glass p-4 d-inline-block">
            <p class="mb-3"><strong>Vị trí trên Google Maps:</strong></p>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3723.839160473156!2d105.742366615327!3d21.036945893058!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x313454b32986e7d1%3A0x6c5c3f7b619c8e7!2zMTIxIEzDqiDEkOG7qWMsIFBoxrDhu51uZyBU4burIExpw6ptLCBOYW0gVOG7qyBMacOqbSwgSMOgIE7hu5lp!5e0!3m2!1svi!2s!4v1698765432100" width="600" height="400" style="border:0;border-radius:15px;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</div>

<!-- FOOTER ĐỎ ĐẸP – GIỐNG HỆT INDEX -->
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