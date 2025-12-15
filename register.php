<?php
session_start();
require 'db.php'; // file db.php đã kết nối library_db

// Nếu đã đăng nhập thì chuyển về trang chủ
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username']);
    $password  = $_POST['password'];
    $confirm   = $_POST['confirm_password'];
    $full_name = trim($_POST['full_name']);

    // Kiểm tra rỗng
    if (empty($username) || empty($password) || empty($full_name)) {
        $error = "Vui lòng điền đầy đủ thông tin!";
    }
    // Kiểm tra mật khẩu trùng khớp
    elseif ($password !== $confirm) {
        $error = "Mật khẩu xác nhận không khớp!";
    }
    // Kiểm tra độ dài mật khẩu
    elseif (strlen($password) < 6) {
        $error = "Mật khẩu phải có ít nhất 6 ký tự!";
    }
    // Kiểm tra username đã tồn tại chưa
    else {
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            $error = "Tên đăng nhập đã được sử dụng!";
        } else {
            // Tạo tài khoản mới – role mặc định là librarian
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, 'librarian')");
            $stmt->execute([$username, $hash, $full_name]);

            $success = "Đăng ký thành công! Bạn có thể đăng nhập ngay bây giờ.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký tài khoản • Library Manager Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            color: white;
        }
        body::before {
            content: ''; position: fixed; inset: 0;
            background: url('https://images.unsplash.com/photo-1491841573634-28140fc7ced7?w=1920') center/cover;
            filter: blur(10px) brightness(0.4);
            z-index: -1;
        }
        .register-card {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(20px);
            border-radius: 28px;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            padding: 3rem 2.5rem;
            width: 100%;
            max-width: 480px;
        }
        .btn-register {
            background: white;
            color: #2a5298;
            font-weight: bold;
            border-radius: 50px;
            padding: 12px;
        }
        .btn-register:hover {
            background: #f0f0f0;
            transform: translateY(-3px);
        }
        .form-control {
            border-radius: 50px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="register-card text-center">
    <i class="fas fa-book-open fa-4x text-warning mb-4"></i>
    <h2 class="mb-4">LIBRARY MANAGER PRO</h2>
    <h4 class="mb-4">ĐĂNG KÝ TÀI KHOẢN MỚI</h4>

    <?php if ($success): ?>
        <div class="alert alert-success mb-4">
            <?= $success ?><br>
            <a href="login.php" class="btn btn-success mt-3">Đi đến Đăng nhập</a>
        </div>
    <?php else: ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" class="mt-4">
            <div class="mb-3">
                <input type="text" name="full_name" class="form-control form-control-lg" 
                       placeholder="Họ và tên" value="<?= $_POST['full_name'] ?? '' ?>" required>
            </div>
            <div class="mb-3">
                <input type="text" name="username" class="form-control form-control-lg" 
                       placeholder="Tên đăng nhập" value="<?= $_POST['username'] ?? '' ?>" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control form-control-lg" 
                       placeholder="Mật khẩu (tối thiểu 6 ký tự)" required>
            </div>
            <div class="mb-4">
                <input type="password" name="confirm_password" class="form-control form-control-lg" 
                       placeholder="Nhập lại mật khẩu" required>
            </div>

            <button type="submit" class="btn btn-register btn-lg w-100">
                <i class="fas fa-user-plus me-2"></i> ĐĂNG KÝ NGAY
            </button>
        </form>

        <div class="mt-4">
            <small>Đã có tài khoản? 
                <a href="login.php" class="text-warning fw-bold text-decoration-none">Đăng nhập tại đây</a>
            </small>
        </div>
    <?php endif; ?>
</div>

</body>
</html>