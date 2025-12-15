<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$success = $error = '';

if ($_POST) {
    $reader_code = strtoupper(trim($_POST['reader_code']));
    $full_name   = trim($_POST['full_name']);
    $class       = trim($_POST['class']);
    $phone       = trim($_POST['phone']);
    $email       = trim($_POST['email']);

    if (empty($reader_code) || empty($full_name)) {
        $error = "Mã độc giả và Họ tên là bắt buộc!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO readers (reader_code, full_name, class, phone, email) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$reader_code, $full_name, $class, $phone, $email]);
            $success = "Thêm độc giả thành công!";
        } catch (PDOException $e) {
            $error = "Mã độc giả đã tồn tại!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thêm độc giả mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{font-family:'Times New Roman',serif;background:linear-gradient(135deg,#1e3c72,#2a5298);color:white;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem;}
        .glass{background:rgba(255,255,255,0.15);backdrop-filter:blur(20px);border-radius:25px;padding:3rem;max-width:600px;width:100%;box-shadow:0 20px 50px rgba(0,0,0,0.6);}
        .form-control{border-radius:15px;text-align:center;height:50px;}
        .btn-home{margin-top:20px;width:100%;padding:12px;font-size:1.1rem;}
    </style>
</head>
<body>
<div class="glass">
    <h2 class="text-center mb-4">THÊM ĐỘC GIẢ MỚI</h2>

    <?php if($success): ?>
        <div class="alert alert-success text-center rounded-pill"><?= $success ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-danger text-center rounded-pill"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" class="row g-3">
        <div class="col-12"><input type="text" name="reader_code" class="form-control" placeholder="Mã độc giả (VD: SV003)" required></div>
        <div class="col-12"><input type="text" name="full_name" class="form-control" placeholder="Họ và tên đầy đủ" required></div>
        <div class="col-12"><input type="text" name="class" class="form-control" placeholder="Lớp (VD: CNTT23B)"></div>
        <div class="col-12"><input type="text" name="phone" class="form-control" placeholder="Số điện thoại"></div>
        <div class="col-12"><input type="email" name="email" class="form-control" placeholder="Email (nếu có)"></div>
        
        <div class="col-12 text-center">
            <button type="submit" class="btn btn-success btn-lg px-5">THÊM NGAY</button>
            <a href="readers.php" class="btn btn-secondary btn-lg px-5">QUAY LẠI DANH SÁCH</a>
        </div>
    </form>

    <!-- ĐÂY LÀ NÚT MỚI BẠN MUỐN -->
    <div class="text-center">
        <a href="index.php" class="btn btn-primary btn-home">
            <i class="fas fa-home"></i> VỀ TRANG CHỦ
        </a>
    </div>
</div>
</body>
</html>