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
    <title>Giới thiệu - Library Manager Pro</title>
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
        .glass{background:rgba(255,255,255,0.95);backdrop-filter:blur(15px);border-radius:20px;padding:2.5rem;box-shadow:0 15px 40px rgba(0,0,0,0.15);}
        .glass h3{color:#9B0000;border-bottom:3px solid #9B0000;padding-bottom:10px;}
        footer{background:#9B0000;color:white;padding:40px 0;margin-top:100px;}
    </style>
</head>
<body>

<!-- MENU ĐỎ ĐẸP (copy nguyên từ index.php) -->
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
                <li class="nav-item"><a class="nav-link active rounded-pill px-3" href="about.php">GIỚI THIỆU</a></li>
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="search.php">TRA CỨU</a></li>
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="services.php">SẢN PHẨM - DỊCH VỤ</a></li>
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
    <h1 class="text-center display-4 fw-bold mb-5 text-primary">GIỚI THIỆU</h1>

    <!-- PHẦN 1: GIỚI THIỆU CHUNG -->
    <div class="glass mb-5">
        <h3 class="text-center"><i class="fas fa-university"></i> GIỚI THIỆU CHUNG</h3>
        <p class="lead text-justify mt-4">
            <strong>Library Manager Pro</strong> là hệ thống quản lý thư viện hiện đại được thiết kế và phát triển dành riêng cho các trường học, cao đẳng, đại học tại Việt Nam. 
            Đồ án được thực hiện vào năm 2025 bởi sinh viên <strong>Nguyễn Nhật Huy</strong> với mục tiêu số hóa hoàn toàn quy trình quản lý thư viện truyền thống.
        </p>
        <p class="lead text-justify">
            Hệ thống tích hợp đầy đủ các chức năng: quản lý sách, quản lý độc giả, mượn/trả sách tự động, cảnh báo quá hạn, tra cứu trực tuyến và báo cáo thống kê chi tiết – giúp giảm tối đa công việc thủ công, nâng cao hiệu quả phục vụ bạn đọc.
        </p>
        <div class="row text-center mt-4">
            <div class="col-md-4"><strong>Phiên bản:</strong> 1.0</div>
            <div class="col-md-4"><strong>Năm hoàn thành:</strong> 2025</div>
            <div class="col-md-4"><strong>Ngôn ngữ:</strong> PHP + MySQL + Bootstrap 5</div>
        </div>
    </div>

    <!-- PHẦN 2: QUY ĐỊNH THƯ VIỆN -->
    <div class="glass">
        <h3 class="text-center"><i class="fas fa-gavel"></i> QUY ĐỊNH SỬ DỤNG THƯ VIỆN</h3>
        <div class="row mt-4">
            <div class="col-lg-6">
                <h5 class="text-danger"><i class="fas fa-book"></i> Quy định mượn - trả sách</h5>
                <ul class="lead">
                    <li>Sinh viên được mượn tối đa <strong>5 cuốn/lần</strong></li>
                    <li>Thời gian mượn: <strong>14 ngày</strong> (có thể gia hạn 1 lần – thêm 7 ngày)</li>
                    <li>Giảng viên: tối đa <strong>10 cuốn</strong>, thời hạn <strong>30 ngày</strong></li>
                    <li>Phạt quá hạn: <strong>5.000đ/cuốn/ngày</strong></li>
                    <li>Mất sách: bồi thường gấp <strong>3 lần giá bìa</strong></li>
                </ul>
            </div>
            <div class="col-lg-6">
                <h5 class="text-danger"><i class="fas fa-rules"></i> Nội quy chung</h5>
                <ul class="lead">
                    <li>Giữ trật tự, không gây ồn ào trong khu vực đọc</li>
                    <li>Không ăn uống, hút thuốc trong thư viện</li>
                    <li>Đặt sách đúng chỗ sau khi sử dụng</li>
                    <li>Không tự ý mang sách ra khỏi thư viện nếu chưa làm thủ tục mượn</li>
                    <li>Chấp hành sự hướng dẫn của cán bộ thư viện</li>
                </ul>
            </div>
        </div>
        <div class="alert alert-info mt-4 text-center">
            <strong>Thư viện mở cửa:</strong> Thứ 2 → Thứ 6: 7h30 - 17h00 | Thứ 7: 8h00 - 12h00 | Chủ nhật: Nghỉ
        </div>
    </div>
</div>

<!-- FOOTER ĐỎ ĐẸP -->
<footer class="text-center">
    <div class="container">
        <p class="mb-2"><i class="fas fa-map-marker-alt"></i> <strong>121 Lê Đức Thọ, Phường Từ Liêm, Hà Nội</strong></p>
        <p class="mb-2"><i class="fas fa-phone"></i> <strong>0975.256.033</strong></p>
        <p class="mb-3"><i class="fas fa-envelope"></i> <strong>nnhuy@gmail.com</strong></p>
        <hr class="bg-white opacity-50 w-50 mx-auto">
        <small>© 2025 Library Manager Pro</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>