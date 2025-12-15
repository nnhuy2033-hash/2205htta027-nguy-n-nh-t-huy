<?php
session_start();
require 'db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Sai tên đăng nhập hoặc mật khẩu!";
        }
    } else {
        $error = "Vui lòng nhập đầy đủ!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập • Library Manager Pro</title>
    <link href="https://cdn.jsdelivr.net/autoload/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
            background: url('https://images.unsplash.com/photo-1491841573634-28140fc7ced7?w=1920') center/cover no-repeat;
            filter: blur(10px) brightness(0.4);
            z-index: -1;
        }
        .login-card {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(20px);
            border-radius: 28px;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            padding: 3rem 2.5rem;
            width: 100%;
            max-width: 420px;
        }
        .btn-login {
            background: white;
            color: #2a5298;
            font-weight: bold;
            border-radius: 50px;
            padding: 12px;
        }
        .btn-login:hover {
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

<div class="login-card text-center">
    <i class="fas fa-book-open fa-4x text-warning mb-4"></i>
    <h2 class="mb-2">LIBRARY MANAGER PRO</h2>
    <h4 class="mb-4">Đăng nhập hệ thống</h4>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="mt-4">
        <div class="mb-3">
            <input type="text" name="username" class="form-control form-control-lg" 
                   placeholder="Tên đăng nhập" value="<?= $_POST['username'] ?? '' ?>" required autofocus>
        </div>
        <div class="mb-4">
            <input type="password" name="password" class="form-control form-control-lg" 
                   placeholder="Mật khẩu" required>
        </div>
        <button type="submit" class="btn btn-login btn-lg w-100 mb-3">
            <i class="fas fa-sign-in-alt me-2"></i> ĐĂNG NHẬP
        </button>
    </form>

    <div class="mt-3">
        <small>Chưa có tài khoản? 
            <a href="register.php" class="text-warning fw-bold text-decoration-none">Đăng ký ngay</a>
        </small>
    </div>

    <hr class="my-4">
    <small class="text-muted">
        Dùng thử nhanh:<br>
        <strong>username:</strong> admin<br>
        <strong>password:</strong> 123456
    </small>
</div>

</body>
</html>