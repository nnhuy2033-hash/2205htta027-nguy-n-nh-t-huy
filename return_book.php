<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$id = $_GET['id'] ?? 0;
if ($id <= 0) {
    header("Location: borrows.php");
    exit;
}

// Lấy thông tin phiếu mượn
$borrow = $pdo->prepare("SELECT * FROM borrows WHERE id = ? AND status != 'returned'")->execute([$id]);
$borrow = $pdo->query("SELECT * FROM borrows WHERE id = $id")->fetch();

if ($borrow) {
    $pdo->beginTransaction();
    try {
        // Cập nhật trạng thái + ngày trả
        $pdo->prepare("UPDATE borrows SET status = 'returned', return_date = CURDATE() WHERE id = ?")->execute([$id]);
        // Tăng lại số bản sách
        $pdo->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = ?")->execute([$borrow['book_id']]);
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
    }
}
header("Location: borrows.php?success=1");
exit;
?>