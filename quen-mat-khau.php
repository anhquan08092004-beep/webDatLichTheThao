<?php
require_once 'includes/functions.php';

if (daDangNhap()) {
    header('Location: index.php');
    exit;
}

$buoc = 1; // Bước 1: nhập email+sdt, Bước 2: đặt mật khẩu mới
$loi       = '';
$thanhCong = '';
$userId    = 0;

// Bước 1 — Xác minh email + số điện thoại
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['xac_minh'])) {
    global $pdo;
    $email = trim($_POST['email'] ?? '');
    $sdt   = trim($_POST['so_dien_thoai'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND so_dien_thoai = ? LIMIT 1");
    $stmt->execute([$email, $sdt]);
    $user = $stmt->fetch();

    if ($user) {
        // Lưu tạm vào session để dùng bước 2
        $_SESSION['reset_user_id'] = $user['id'];
        $buoc = 2;
    } else {
        $loi = 'Email hoặc số điện thoại không đúng!';
        $buoc = 1;
    }
}

// Bước 2 — Đặt mật khẩu mới
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['doi_mat_khau'])) {
    global $pdo;
    $matKhauMoi = $_POST['mat_khau_moi']  ?? '';
    $nhapLai    = $_POST['nhap_lai']       ?? '';
    $resetId    = (int)($_SESSION['reset_user_id'] ?? 0);

    if (empty($matKhauMoi) || strlen($matKhauMoi) < 6) {
        $loi  = 'Mật khẩu phải có ít nhất 6 ký tự!';
        $buoc = 2;
    } elseif ($matKhauMoi !== $nhapLai) {
        $loi  = 'Mật khẩu nhập lại không khớp!';
        $buoc = 2;
    } elseif (!$resetId) {
        $loi  = 'Phiên làm việc hết hạn, vui lòng thử lại!';
        $buoc = 1;
    } else {
        $hash = password_hash($matKhauMoi, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET mat_khau = ? WHERE id = ?");
        $stmt->execute([$hash, $resetId]);
        unset($_SESSION['reset_user_id']);
        $thanhCong = 'Đổi mật khẩu thành công!';
        $buoc = 1;
    }
}

// Giữ lại bước 2 nếu session còn
if (isset($_SESSION['reset_user_id']) && $buoc === 1 && empty($thanhCong)) {
    $buoc = 2;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - SportBook</title>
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

        /* Bước hiển thị */
        .buoc-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 24px;
        }
        .buoc {
            width: 28px; height: 28px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700;
            background: #e5e7eb; color: #9ca3af;
        }
        .buoc.active { background: #16a34a; color: white; }
        .buoc-line   { flex: 1; height: 2px; background: #e5e7eb; max-width: 60px; }

        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            font-size: 13px; font-weight: 600;
            color: #374151; margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 15px; font-family: inherit;
        }
        .form-group input:focus { outline: none; border-color: #16a34a; }

        .btn-submit {
            width: 100%; padding: 12px;
            background: #16a34a; color: white;
            border: none; border-radius: 8px;
            font-size: 16px; font-weight: 600;
            cursor: pointer; font-family: inherit;
        }
        .btn-submit:hover { background: #15803d; }

        .alert-error {
            background: #fef2f2; color: #dc2626;
            border: 1px solid #fecaca;
            padding: 12px 16px; border-radius: 8px;
            margin-bottom: 16px; font-size: 14px;
        }
        .alert-success {
            background: #f0fdf4; color: #15803d;
            border: 1px solid #bbf7d0;
            padding: 12px 16px; border-radius: 8px;
            margin-bottom: 16px; font-size: 14px;
        }
        .footer-text {
            text-align: center; margin-top: 18px;
            font-size: 14px; color: #6b7280;
        }
        .footer-text a { color: #16a34a; font-weight: 600; }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h2>🔑 Quên mật khẩu</h2>
        <p>Đặt lại mật khẩu của bạn</p>
    </div>
    <div class="card-body">

        <!-- Chỉ báo bước -->
        <div class="buoc-wrap">
            <div class="buoc <?= $buoc >= 1 ? 'active' : '' ?>">1</div>
            <div class="buoc-line"></div>
            <div class="buoc <?= $buoc >= 2 ? 'active' : '' ?>">2</div>
        </div>

        <?php if ($loi): ?>
            <div class="alert-error">❌ <?= e($loi) ?></div>
        <?php endif; ?>

        <?php if ($thanhCong): ?>
            <div class="alert-success">
                ✅ <?= e($thanhCong) ?><br><br>
                <a href="login.php">→ Đăng nhập ngay</a>
            </div>
        <?php elseif ($buoc === 1): ?>

        <!-- Bước 1: Xác minh danh tính -->
        <p style="font-size:14px;color:#6b7280;margin-bottom:20px">
            Nhập email và số điện thoại đã đăng ký để xác minh danh tính.
        </p>
        <form method="POST">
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
            <button type="submit" name="xac_minh" class="btn-submit">
                Xác minh →
            </button>
        </form>

        <?php elseif ($buoc === 2): ?>

        <!-- Bước 2: Đặt mật khẩu mới -->
        <p style="font-size:14px;color:#6b7280;margin-bottom:20px">
            ✅ Xác minh thành công! Nhập mật khẩu mới của bạn.
        </p>
        <form method="POST">
            <div class="form-group">
                <label>🔒 Mật khẩu mới</label>
                <input type="password" name="mat_khau_moi"
                       placeholder="Ít nhất 6 ký tự" required>
            </div>
            <div class="form-group">
                <label>🔒 Nhập lại mật khẩu mới</label>
                <input type="password" name="nhap_lai"
                       placeholder="Nhập lại mật khẩu" required>
            </div>
            <button type="submit" name="doi_mat_khau" class="btn-submit">
                Đặt mật khẩu mới →
            </button>
        </form>

        <?php endif; ?>

        <div class="footer-text">
            Nhớ mật khẩu rồi? <a href="login.php">Đăng nhập</a>
        </div>
    </div>
</div>

</body>
</html>