<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$id = $_GET['id'] ?? 0;
$book = $pdo->prepare("SELECT * FROM books WHERE id = ?")->execute([$id]);
$book = $pdo->query("SELECT * FROM books WHERE id = $id")->fetch();

if (!$book) { die("Không tìm thấy sách!"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn         = trim($_POST['isbn']);
    $title        = trim($_POST['title']);
    $author       = trim($_POST['author']);
    $category     = trim($_POST['category']);
    $publisher    = trim($_POST['publisher']);
    $publish_year = $_POST['publish_year'];
    $total_copies = (int)$_POST['total_copies'];

    // Nếu thay đổi số lượng → cập nhật available_copies hợp lý
    $available = $total_copies >= $book['available_copies'] ? $total_copies - ($book['total_copies'] - $book['available_copies']) : $total_copies;

    $stmt = $pdo->prepare("UPDATE books SET isbn=?, title=?, author=?, category=?, publisher=?, publish_year=?, total_copies=?, available_copies=? WHERE id=?");
    $stmt->execute([$isbn, $title, $author, $category, $publisher, $publish_year, $total_copies, $available, $id]);

    header("Location: books.php?updated=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sửa sách • Library Manager Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{font-family:'Times New Roman',serif;background:linear-gradient(135deg,#1e3c72,#2a5298);color:white;min-height:100vh;padding:2rem;}
        .card-glass{background:rgba(255,255,255,0.15);backdrop-filter:blur(20px);border-radius:20px;border:1px solid rgba(255,255,255,0.2);}
    </style>
</head>
<body>
<div class="container">
    <div class="card-glass p-5" style="max-width:700px;margin:auto;">
        <h2 class="text-center mb-4">SỬA THÔNG TIN SÁCH</h2>
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6"><input type="text" name="isbn" class="form-control" value="<?=htmlspecialchars($book['isbn']??'')?>" placeholder="ISBN"></div>
                <div class="col-md-6"><input type="text" name="title" class="form-control" value="<?=htmlspecialchars($book['title'])?>" required></div>
                <div class="col-md-6"><input type="text" name="author" class="form-control" value="<?=htmlspecialchars($book['author'])?>" required></div>
                <div class="col-md-6"><input type="text" name="category" class="form-control" value="<?=htmlspecialchars($book['category']??'')?>"></div>
                <div class="col-md-6"><input type="text" name="publisher" class="form-control" value="<?=htmlspecialchars($book['publisher']??'')?>"></div>
                <div class="col-md-6"><input type="number" name="publish_year" class="form-control" value="<?=$book['publish_year']?>" min="1800" max="2030"></div>
                <div class="col-md-6"><input type="number" name="total_copies" class="form-control" value="<?=$book['total_copies']?>" min="1" required></div>
            </div>
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary btn-lg px-5">LƯU THAY ĐỔI</button>
                <a href="books.php" class="btn btn-secondary btn-lg px-5">HỦY</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>