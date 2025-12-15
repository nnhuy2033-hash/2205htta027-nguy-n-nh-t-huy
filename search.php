<?php 
session_start(); 
require 'db.php'; 
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$keyword = $_GET['q'] ?? '';
$results = [];
if ($keyword) {
    $stmt = $pdo->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR isbn LIKE ? ORDER BY title LIMIT 50");
    $stmt->execute(["%$keyword%","%$keyword%","%$keyword%"]);
    $results = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tra cứu sách - Library Manager Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <style>
        body{font-family:'Times New Roman',serif;background:linear-gradient(135deg,#87CEEB,#E0F7FA);color:#333;padding-bottom:180px;}
        body::before{content:'';position:fixed;inset:0;background:url('https://images.unsplash.com/photo-1491841573634-28140fc7ced7?w=1920') center/cover;opacity:0.25;z-index:-1;}
        .navbar-main{background:#9B0000 !important;padding:14px 0;box-shadow:0 5px 20px rgba(0,0,0,0.4);}
        .nav-link{color:#fff !important;font-weight:bold;padding:8px 16px !important;white-space:nowrap;border-radius:8px;}
        .nav-link:hover,.nav-link.active{background:#c62828;transform:scale(1.08);}
        .glass{background:rgba(255,255,255,0.95);backdrop-filter:blur(15px);border-radius:20px;padding:2rem;box-shadow:0 15px 40px rgba(0,0,0,0.15);}
        footer{background:#9B0000;color:white;padding:40px 0;margin-top:100px;}
    </style>
</head>
<body>

<!-- MENU ĐỎ -->
<nav class="navbar navbar-expand-lg navbar-main">
    <div class="container-fluid px-4">
        <a class="navbar-brand text-white fw-bold" href="index.php"><i class="fas fa-book-open text-warning"></i> Library Manager Pro</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="index.php">TRANG CHỦ</a></li>
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="about.php">GIỚI THIỆU</a></li>
                <li class="nav-item"><a class="nav-link active rounded-pill px-3" href="search.php">TRA CỨU</a></li>
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="services.php">SẢN PHẨM - DỊCH VỤ</a></li>
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="help.php">TRỢ GIÚP</a></li>
                <li class="nav-item"><a class="nav-link rounded-pill px-3" href="contact.php">LIÊN HỆ</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white">Xin chào <strong><?=htmlspecialchars($_SESSION['username']??'Admin')?></strong></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Đăng xuất</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h1 class="text-center display-4 fw-bold mb-5 text-primary"><i class="fas fa-search"></i> TRA CỨU SÁCH</h1>
    
    <div class="glass mb-4">
        <form class="row g-3">
            <div class="col-md-10">
                <input type="text" name="q" class="form-control form-control-lg" placeholder="Nhập tên sách, tác giả, ISBN..." value="<?=htmlspecialchars($keyword)?>" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-danger btn-lg w-100"><i class="fas fa-search"></i> Tìm kiếm</button>
            </div>
        </form>
    </div>

    <?php if ($keyword): ?>
        <div class="glass">
            <h4>Kết quả cho: <strong class="text-danger">"<?=htmlspecialchars($keyword)?>"</strong> (<?=count($results)?> cuốn)</h4>
            <?php if ($results): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-danger">
                            <tr><th>STT</th><th>Tựa đề</th><th>Tác giả</th><th>ISBN</th><th>Năm XB</th><th>Còn lại</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($results as $i => $b): ?>
                                <tr>
                                    <td><?= $i+1 ?></td>
                                    <td><strong><?=htmlspecialchars($b['title'])?></strong></td>
                                    <td><?=htmlspecialchars($b['author'])?></td>
                                    <td><?=htmlspecialchars($b['isbn'])?></td>
                                    <td><?=$b['publish_year']?></td>
                                    <td><span class="badge <?= $b['available_copies']>0?'bg-success':'bg-secondary' ?>"><?= $b['available_copies'] ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-book-open fa-5x text-muted mb-3"></i>
                    <p class="lead">Không tìm thấy sách nào phù hợp.</p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<footer class="text-center">
    <div class="container">
        <p class="mb-2"><i class="fas fa-map-marker-alt"></i> <strong>121 Lê Đức Thọ, Phường Từ Liêm, Hà Nội</strong></p>
        <p class="mb-2"><i class="fas fa-phone"></i> <strong>0975.256.033</strong></p>
        <p class="mb-3"><i class="fas fa-envelope"></i> <strong>nnhuy@gmail.com</strong></p>
        <hr class="bg-white opacity-50 w-50 mx-auto">
        <small>© 2025 Library Manager Pro – Đồ án tốt nghiệp xuất sắc</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>