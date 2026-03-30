<?php
require_once 'includes/functions.php';

// Đã đăng nhập rồi thì về trang chủ
if (daDangNhap()) {
    header('Location: index.php');
    exit;
}

$loi       = '';
$thanhCong = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hoTen   = trim($_POST['ho_ten']        ?? '');
    $email   = trim($_POST['email']         ?? '');
    $sdt     = trim($_POST['so_dien_thoai'] ?? '');
    $matKhau = $_POST['mat_khau']           ?? '';
    $nhapLai = $_POST['nhap_lai']           ?? '';

    if (empty($hoTen) || empty($email) || empty($sdt) || empty($matKhau)) {
        $loi = 'Vui lòng điền đầy đủ tất cả các trường!';
    } elseif (strlen($matKhau) < 6) {
        $loi = 'Mật khẩu phải có ít nhất 6 ký tự!';
    } elseif ($matKhau !== $nhapLai) {
        $loi = 'Mật khẩu nhập lại không khớp!';
    } else {
        $kq = dangKy($hoTen, $email, $sdt, $matKhau);
        if ($kq['ok']) {
            $thanhCong = $kq['msg'];
        } else {
            $loi = $kq['msg'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - SportBook</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            width: 100%;
            max-width: 440px;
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

        .form-group { margin-bottom: 16px; }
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
            margin-top: 4px;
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
        .alert-success {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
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
        <h2>🎉 Đăng ký</h2>
        <p>Tạo tài khoản miễn phí ngay!</p>
    </div>
    <div class="card-body">

        <?php if ($loi): ?>
            <div class="alert-error">❌ <?= e($loi) ?></div>
        <?php endif; ?>

        <?php if ($thanhCong): ?>
            <div class="alert-success">
                ✅ <?= e($thanhCong) ?><br><br>
                <a href="login.php">→ Đăng nhập ngay</a>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>👤 Họ và tên</label>
                <input type="text" name="ho_ten"
                       placeholder="Nguyễn Văn A"
                       value="<?= e($_POST['ho_ten'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>📧 Email</label>
                <input type="email" name="email"
                       placeholder="your@email.com"
                       value="<?= e($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>📱 Số điện thoại</label>
                <input type="tel" name="so_dien_thoai"
                       placeholder="0901234567"
                       value="<?= e($_POST['so_dien_thoai'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>🔒 Mật khẩu</label>
                <input type="password" name="mat_khau"
                       placeholder="Ít nhất 6 ký tự" required>
            </div>
            <div class="form-group">
                <label>🔒 Nhập lại mật khẩu</label>
                <input type="password" name="nhap_lai"
                       placeholder="Nhập lại mật khẩu" required>
            </div>
            <button type="submit" class="btn-submit">Tạo tài khoản →</button>
        </form>

        <div class="footer-text">
            Đã có tài khoản?
            <a href="login.php">Đăng nhập</a>
        </div>

    </div>
</div>

</body>
</html>