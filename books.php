<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$books = $pdo->query("SELECT * FROM books ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý sách • Library Manager Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            font-family:'Times New Roman',serif;
            background:linear-gradient(135deg,#1e3c72,#2a5298);
            color:white;
            min-height:100vh;
            padding:2rem;
        }
        .glass{
            background:rgba(255,255,255,0.12);
            backdrop-filter:blur(20px);
            border-radius:20px;
            border:1px solid rgba(255,255,255,0.2);
            padding:2rem;
        }
        .cover-img{
            width:90px;
            height:130px;
            object-fit:cover;
            border-radius:10px;
            box-shadow:0 8px 20px rgba(0,0,0,0.5);
            transition:transform 0.3s;
        }
        .cover-img:hover{transform:scale(1.3);z-index:10;}
        .table-dark{background:#1e3c72 !important;}
    </style>
</head>
<body>
<div class="container glass">
    <h1 class="text-center mb-4">DANH SÁCH SÁCH</h1>
    <div class="text-end mb-3">
        <a href="add_book.php" class="btn btn-success btn-lg">+ Thêm sách mới</a>
    </div>

    <table class="table table-dark table-striped text-center align-middle">
        <thead>
            <tr>
                <th>Ảnh bìa</th>
                <th>Tựa đề</th>
                <th>Tác giả</th>
                <th>ISBN</th>
                <th>Tổng</th>
                <th>Còn</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($books as $b): ?>
            <tr>
<td>
    <?php if (!empty($b['cover_image'])): ?>
        <img src="data:image/jpeg;base64,<?= base64_encode($b['cover_image']) ?>" 
             class="cover-img" 
             alt="<?= htmlspecialchars($b['title']) ?>">
    <?php else: ?>
        <img src="https://via.placeholder.com/90x130/336699/FFFFFF?text=No+Image" 
             class="cover-img" 
             alt="No image">
    <?php endif; ?>
</td>
                                <td class="fw-bold"><?= htmlspecialchars($b['title']) ?></td>
                <td><?= htmlspecialchars($b['author']) ?></td>
                <td><?= $b['isbn'] ?></td>
                <td><span class="badge bg-info"><?= $b['total_copies'] ?></span></td>
                <td><span class="badge bg-<?= $b['available_copies']>0?'success':'danger' ?>">
                    <?= $b['available_copies'] ?>
                </span></td>
                <td>
                    <a href="edit_book.php?id=<?= $b['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <a href="delete_book.php?id=<?= $b['id'] ?>" class="btn btn-danger btn-sm" 
                       onclick="return confirm('Xóa thật không?')">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="text-center">
        <a href="index.php" class="btn btn-primary btn-lg">Về trang chủ</a>
    </div>
</div>
</body>
</html>