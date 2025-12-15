<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// Xử lý cập nhật trạng thái nhanh (ajax style nhưng dùng form ẩn)
if (isset($_POST['update_status'])) {
    $id = $_POST['borrow_id'];
    $status = $_POST['status'];
    $pdo->prepare("UPDATE borrows SET status = ? WHERE id = ?")->execute([$status, $id]);
    if ($status == 'returned') {
        $book_id = $pdo->query("SELECT book_id FROM borrows WHERE id = $id")->fetchColumn();
        $pdo->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = ?")->execute([$book_id]);
    }
    header("Location: borrows.php");
    exit;
}

$borrows = $pdo->query("
    SELECT b.*, r.full_name, bk.title 
    FROM borrows b 
    JOIN readers r ON b.reader_id = r.id 
    JOIN books bk ON b.book_id = bk.id 
    ORDER BY b.borrow_date DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mượn/Trả sách • Library Manager Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{font-family:'Times New Roman',serif;background:linear-gradient(135deg,#1e3c72,#2a5298);color:white;min-height:100vh;padding:3rem;}
        .glass{background:rgba(255,255,255,0.12);backdrop-filter:blur(20px);border-radius:20px;padding:2.5rem;}
        .status-badge{padding:8px 15px;border-radius:50px;font-weight:bold;}
    </style>
</head>
<body>
<div class="container glass">
    <h1 class="text-center mb-4">MƯỢN / TRẢ SÁCH</h1>
    <a href="add_borrow.php" class="btn btn-success btn-lg mb-4">+ Tạo phiếu mượn mới</a>

    <table class="table table-dark table-striped text-center">
        <thead>
            <tr>
                <th>Mã phiếu</</th>
                <th>Độc giả</th>
                <th>Sách</th>
                <th>Ngày mượn</th>
                <th>Hạn trả</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($borrows as $b): ?>
            <tr>
                <td><strong>#<?= $b['id'] ?></strong></td>
                <td><?= htmlspecialchars($b['full_name']) ?></td>
                <td><?= htmlspecialchars($b['title']) ?></td>
                <td><?= $b['borrow_date'] ?></td>
                <td><?= $b['due_date'] ?></td>
                <td>
                    <form method="post" class="d-inline">
                        <input type="hidden" name="borrow_id" value="<?= $b['id'] ?>">
                        <select name="status" onchange="this.form.submit()" class="status-badge border-0 <?= $b['status']=='borrowed'?'bg-warning':($b['status']=='returned'?'bg-success':'bg-danger') ?>">
                            <option value="borrowed" <?= $b['status']=='borrowed'?'selected':'' ?>>Đang mượn</option>
                            <option value="returned" <?= $b['status']=='returned'?'selected':'' ?>>Đã trả</option>
                            <option value="overdue" <?= $b['status']=='overdue'?'selected':'' ?>>Quá hạn</option>
                        </select>
                        <input type="hidden" name="update_status" value="1">
                    </form>
                </td>
                <td>
                    <?php if($b['status'] != 'returned'): ?>
                    <a href="return_book.php?id=<?= $b['id'] ?>" class="btn btn-light btn-sm" 
                       onclick="return confirm('Xác nhận trả sách?')">Trả sách</a>
                    <?php else: ?>
                        <span class="text-success">Đã trả</span>
                    <?php endif; ?>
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