<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn          = trim($_POST['isbn']);
    $title         = trim($_POST['title']);
    $author        = trim($_POST['author']);
    $category      = trim($_POST['category']);
    $publisher     = trim($_POST['publisher']);
    $publish_year  = $_POST['publish_year'];
    $total_copies  = (int)$_POST['total_copies'];
    $cover_image   = 'default.jpg'; // có thể nâng cấp upload ảnh sau

    if (empty($title) || empty($author) || $total_copies < 1) {
        $error = "Vui lòng điền đầy đủ thông tin bắt buộc!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO books 
                (isbn, title, author, category, publisher, publish_year, total_copies, available_copies, cover_image) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$isbn, $title, $author, $category, $publisher, $publish_year, $total_copies, $total_copies, $cover_image]);
            $success = "Thêm sách thành công!";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "ISBN đã tồn tại trong hệ thống!";
            } else {
                $error = "Lỗi: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thêm sách mới • Library Manager Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{font-family:'Times New Roman',serif;background:linear-gradient(135deg,#1e3c72,#2a5298);color:white;min-height:100vh;padding:2rem;}
        .card-glass{background:rgba(255,255,255,0.15);backdrop-filter:blur(20px);border-radius:20px;border:1px solid rgba(255,255,255,0.2);}
    </style>
</head>
<body>
<div class="container">
    <div class="card-glass p-5" style="max-width:700px;margin:auto;">
        <h2 class="text-center mb-4">THÊM SÁCH MỚI</h2>

        <?php if($success): ?><div class="alert alert-success text-center"><?= $success ?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger text-center"><?= $error ?></div><?php endif; ?>

        <form method="post">
            <div class="row g-3">
                <div class="col-md-6"><input type="text" name="isbn" class="form-control" placeholder="ISBN (để trống nếu không có)"></div>
                <div class="col-md-6"><input type="text" name="title" class="form-control" placeholder="Tựa đề sách *" required></div>
                <div class="col-md-6"><input type="text" name="author" class="form-control" placeholder="Tác giả *" required></div>
                <div class="col-md-6"><input type="text" name="category" class="form-control" placeholder="Thể loại"></div>
                <div class="col-md-6"><input type="text" name="publisher" class="form-control" placeholder="Nhà xuất bản"></div>
                <div class="col-md-6"><input type="number" name="publish_year" class="form-control" placeholder="Năm xuất bản" min="1800" max="2030"></div>
                <div class="col-md-6"><input type="number" name="total_copies" class="form-control" placeholder="Số bản *" value="1" min="1" required></div>
            </div>
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success btn-lg px-5">THÊM SÁCH</button>
                <a href="books.php" class="btn btn-secondary btn-lg px-5">QUAY LẠI</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>