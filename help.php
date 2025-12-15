<?php session_start(); require 'db.php'; if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; } ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trợ giúp - Library Manager Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <style>
        body{font-family:'Times New Roman',serif;background:linear-gradient(135deg,#87CEEB,#E0F7FA);color:#333;padding-bottom:180px;}
        body::before{content:'';position:fixed;inset:0;background:url('https://images.unsplash.com/photo-1491841573634-28140fc7ced7?w=1920') center/cover;opacity:0.25;z-index:-1;}
        .navbar-main{background:#9B0000 !important;padding:14px 0;box-shadow:0 5px 20px rgba(0,0,0,0.4);}
        .nav-link{color:#fff !important;font-weight:bold;padding:8px 16px !important;white-space:nowrap;border-radius:8px;}
        .nav-link:hover,.nav-link.active{background:#c62828;transform:scale(1.08);}
        .glass{background:rgba(255,255,255,0.95);backdrop-filter:blur(15px);border-radius:20px;padding:3rem;box-shadow:0 15px 40px rgba(0,0,0,0.15);}
        footer{background:#9B0000;color:white;padding:40px 0;margin-top:100px;}
    </style>
</head>
<body>

<!-- MENU ĐỎ + FOOTER ĐỎ GIỐNG HỆT CÁC TRANG KHÁC -->
<!-- Copy nguyên từ contact.php hoặc about.php -->

<div class="container mt-5">
    <h1 class="text-center display-4 fw-bold mb-5 text-primary"><i class="fas fa-question-circle"></i> TRỢ GIÚP & HƯỚNG DẪN</h1>
    
    <div class="glass">
        <h3 class="text-danger mb-4"><i class="fas fa-bookmark"></i> Hướng dẫn sử dụng hệ thống</h3>
        <ol class="lead fs-5">
            <li>Đăng nhập bằng tài khoản được cấp</li>
            <li>Vào <strong>Quản lý sách</strong> → thêm/sửa/xóa sách</li>
            <li>Vào <strong>Mượn/Trả sách</strong> → chọn độc giả → chọn sách → tạo phiếu mượn</li>
            <li>Dùng chức năng <strong>Tra cứu</strong> để tìm sách nhanh</li>
            <li>Sách quá hạn sẽ tự động hiển thị màu đỏ ở trang chủ</li>
        </ol>
        <hr>
        <h4 class="text-success"><i class="fas fa-headset"></i> Hỗ trợ kỹ thuật</h4>
        <p class="lead">
            Hotline: <strong class="text-primary">0975.256.033</strong><br>
            Email: <a href="mailto:nnhuy@gmail.com">nnhuy@gmail.com</a><br>
            Thời gian hỗ trợ: 7h30 - 17h00 (Thứ 2 → Thứ 6)
        </p>
    </div>
</div>

<!-- FOOTER ĐỎ -->
<?php include 'footer.html'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>