<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$success = $error = '';
$readers = $pdo->query("SELECT id, reader_code, full_name FROM readers ORDER BY full_name")->fetchAll();
$books   = $pdo->query("SELECT id, title, available_copies FROM books WHERE available_copies > 0 ORDER BY title")->fetchAll();

if ($_POST) {
    $reader_id = $_POST['reader_id'];
    $book_id   = $_POST['book_id'];
    $due_days  = (int)$_POST['due_days'] ?: 14;

    try {
        $pdo->prepare("INSERT INTO borrows (reader_id, book_id, due_date) VALUES (?, ?, DATE_ADD(CURDATE(), INTERVAL ? DAY))")
            ->execute([$reader_id, $book_id, $due_days]);
        $pdo->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id = ?")->execute([$book_id]);
        $success = "Tạo phiếu mượn thành công!";
    } catch (Exception $e) {
        $error = "Lỗi: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tạo phiếu mượn • Library Manager Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{font-family:'Times New Roman',serif;background:linear-gradient(135deg,#1e3c72,#2a5298);color:white;min-height:100vh;padding:3rem;}
        .glass{background:rgba(255,255,255,0.15);backdrop-filter:blur(20px);border-radius:20px;padding:3rem;max-width:800px;margin:auto;}
    </style>
</head>
<body>
<div class="container glass text-center">
    <h1 class="mb-4">TẠO PHIẾU MƯỢN MỚI</h1>
    <?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="post" class="row g-4">
        <div class="col-md-6">
            <select name="reader_id" class="form-select form-select-lg" required>
                <option value="">-- Chọn độc giả --</option>
                <?php foreach($readers as $r): ?>
                    <option value="<?= $r['id'] ?>"><?= $r['reader_code'] ?> - <?= htmlspecialchars($r['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <select name="book_id" class="form-select form-select-lg" required>
                <option value="">-- Chọn sách --</option>
                <?php foreach($books as $b): ?>
                    <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['title']) ?> (Còn: <?= $b['available_copies'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12">
            <input type="number" name="due_days" class="form-control form-control-lg text-center" value="14" placeholder="Số ngày được mượn">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-success btn-lg px-5">TẠO PHIẾU MƯỢN</button>
            <a href="borrows.php" class="btn btn-secondary btn-lg px-5">QUAY LẠI</a>
        </div>
    </form>
</div>
</body>
</html>