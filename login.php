<?php
require_once 'includes/functions.php';

// Nếu đã đăng nhập rồi thì về trang chủ luôn
if (daDangNhap()) {
    header('Location: index.php');
    exit;
}

$loi = '';
$thanhCong = '';

// Khi người dùng bấm Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $matKhau  = $_POST['mat_khau'] ?? '';

    if (empty($email) || empty($matKhau)) {
        $loi = 'Vui lòng nhập đầy đủ email và mật khẩu!';
    } elseif (dangNhap($email, $matKhau)) {
        header('Location: index.php');
        exit;
    } else {
        $loi = 'Email hoặc mật khẩu không đúng, thử lại nhé!';
    }
}
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - SportBook</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 4px 20px rgba(0,0,0,.1);
        }
        .card-header {
            background: #16a34a;
            padding: 32px;
            text-align: center;
            color: white;
        }
        .card-header h2 { font-size: 22px; margin-bottom: 6px; }
        .card-header p  { opacity: .8; font-size: 14px; }
        .card-body { padding: 32px; }

        .form-group { margin-bottom: 18px; }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            transition: border-color .2s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #16a34a;
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-submit:hover { background: #15803d; }

        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        .footer-text {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: #6b7280;
        }
        .footer-text a { color: #16a34a; font-weight: 600; }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h2>🔐 Đăng nhập</h2>
        <p>Chào mừng bạn quay trở lại!</p>
    </div>
    <div class="card-body">

        <?php if ($loi): ?>
            <div class="alert-error">❌ <?= e($loi) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>📧 Email</label>
                <input type="email" name="email" placeholder="your@email.com"
                       value="<?= e($_POST['email'] ?? '') ?>" required autofocus>
            </div>
            <div class="form-group">
                <label>🔒 Mật khẩu</label>
                <input type="password" name="mat_khau" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-submit">Đăng nhập →</button>
        </form>

       <div style="text-align:right; margin-bottom:16px">
    <a href="quen-mat-khau.php" style="font-size:13px;color:#16a34a">Quên mật khẩu?</a>
</div>

<div class="footer-text">
    Chưa có tài khoản?
    <a href="register.php">Đăng ký ngay</a>
</div>

        <!-- Gợi ý tài khoản thử -->
        <div style="margin-top:16px;padding:12px;background:#f9fafb;border-radius:8px;font-size:12px;color:#6b7280">
            💡 <strong>Thử:</strong> admin@sportbook.vn — mật khẩu: <code>123456</code>
        </div>

    </div>
</div>

</body>
</html>