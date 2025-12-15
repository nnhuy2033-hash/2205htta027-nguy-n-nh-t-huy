<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$total_books     = $pdo->query("SELECT SUM(total_copies) FROM books")->fetchColumn() ?: 0;
$available_books = $pdo->query("SELECT SUM(available_copies) FROM books")->fetchColumn() ?: 0;
$borrowed_count  = $pdo->query("SELECT COUNT(*) FROM borrows WHERE status = 'borrowed'")->fetchColumn();
$overdue_count   = $pdo->query("SELECT COUNT(*) FROM borrows WHERE status = 'overdue'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Library Manager Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <style>
        body{
            font-family:'Times New Roman',serif;
            background:linear-gradient(135deg, #87CEEB, #E0F7FA);
            color:#333;
            min-height:100vh;
            margin:0;
            padding-bottom:180px;
        }
        body::before{
            content:'';position:fixed;inset:0;
            background:url('https://images.unsplash.com/photo-1491841573634-28140fc7ced7?w=1920') center/cover;
            opacity:0.25;
            z-index:-1;
        }
        .glass{
            background:rgba(255,255,255,0.92);
            backdrop-filter:blur(15px);
            border-radius:20px;
            border:1px solid rgba(0,0,0,0.1);
            box-shadow:0 15px 35px rgba(0,0,0,0.15);
            transition:all 0.3s;
        }
        .glass:hover{transform:translateY(-12px);box-shadow:0 25px 50px rgba(0,0,0,0.2);}
        
        /* MENU ĐỎ ĐẸP – CÁC CHỮ LUÔN NẰM TRÊN 1 DÒNG */
        .navbar-main{
            background:#9B0000 !important;
            padding:14px 0;
            box-shadow:0 5px 20px rgba(0,0,0,0.4);
            min-height:68px;
        }
        .nav-link{
            color:#fff !important;
            font-weight:bold;
            font-size:1.05rem;
            padding:8px 16px !important;
            white-space:nowrap;
            border-radius:8px;
            transition:0.3s;
        }
        .nav-link:hover, .nav-link.active{
            background:#c62828;
            transform:scale(1.08);
        }
        .navbar-brand{
            font-size:1.6rem;
            font-weight:bold;
        }
        .icon-big{font-size:4.5rem;color:#1565c0;}
        footer{
            background:#9B0000;
            color:white;
            padding:40px 0;
            margin-top:100px;
        }
        h1, h3, p { text-shadow: 1px 1px 3px rgba(0,0,0,0.2); }
    </style>
</head>
<body>

<!-- MENU ĐỎ ĐẸP – CÁC CHỮ KHÔNG BAO GIỜ XUỐNG DÒNG -->
<nav class="navbar navbar-expand-lg navbar-main">
    <div class="container-fluid px-4">
        <a class="navbar-brand text-white" href="index.php">
            <i class="fas fa-book-open text-warning"></i> Library Manager Pro
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav mx-auto gap-1"> <!-- gap-1 để đều nhau -->
                <li class="nav-item"><a class="nav-link active rounded-pill px-3" href="index.php">TRANG CHỦ</a></li>
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="about.php">GIỚI THIỆU</a></li>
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

<div class="container pt-4">
    <h1 class="text-center display-4 fw-bold my-5 text-dark">HỆ THỐNG QUẢN LÝ THƯ VIỆN</h1>

    <!-- 4 ô thống kê -->
    <div class="row g-4 mb-5 text-center justify-content-center">
        <div class="col-6 col-md-3"><div class="glass p-4"><i class="fas fa-book icon-big mb-3"></i><h3 class="text-primary"><?= number_format($total_books) ?></h3><p class="fw-bold">Tổng bản sách</p></div></div>
        <div class="col-6 col-md-3"><div class="glass p-4"><i class="fas fa-book-open icon-big text-success mb-3"></i><h3 class="text-success"><?= number_format($available_books) ?></h3><p class="fw-bold">Còn lại</p></div></div>
        <div class="col-6 col-md-3"><div class="glass p-4"><i class="fas fa-book-reader icon-big text-warning mb-3"></i><h3 class="text-warning"><?= $borrowed_count ?></h3><p class="fw-bold">Đang mượn</p></div></div>
        <div class="col-6 col-md-3"><div class="glass p-4"><i class="fas fa-exclamation-triangle icon-big text-danger mb-3"></i><h3 class="text-danger"><?= $overdue_count ?></h3><p class="fw-bold">Quá hạn</p></div></div>
    </div>

    <!-- 3 chức năng chính -->
    <div class="row g-5 justify-content-center text-center">
        <div class="col-md-4 col-10">
            <a href="books.php" class="text-decoration-none">
                <div class="glass p-5"><i class="fas fa-book-medical icon-big text-primary mb-4"></i><h3 class="text-primary">QUẢN LÝ SÁCH</h3></div>
            </a>
        </div>
        <div class="col-md-4 col-10">
            <a href="borrows.php" class="text-decoration-none">
                <div class="glass p-5"><i class="fas fa-exchange-alt icon-big text-success mb-4"></i><h3 class="text-success">MƯỢN / TRẢ SÁCH</h3></div>
            </a>
        </div>
        <div class="col-md-4 col-10">
            <a href="readers.php" class="text-decoration-none">
                <div class="glass p-5"><i class="fas fa-user-graduate icon-big text-warning mb-4"></i><h3 class="text-warning">QUẢN LÝ ĐỘC GIẢ</h3></div>
            </a>
        </div>
    </div>
</div>

<!-- Footer đỏ đẹp -->
<footer class="text-center">
    <div class="container">
        <p class="mb-2"><i class="fas fa-map-marker-alt"></i> <strong>121 Lê Đức Thọ, Phường Từ Liêm, Hà Nội</strong></p>
        <p class="mb-2"><i class="fas fa-phone"></i> <strong>0975.256.033</strong></p>
        <p class="mb-3"><i class="fas fa-envelope"></i> <strong>nnhuy@gmail.com</strong></p>
        <hr class="bg-white opacity-50 w-50 mx-auto">
        <small>© 2025 Library Manager Pro – Đồ án xuất sắc nhất khoa</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>