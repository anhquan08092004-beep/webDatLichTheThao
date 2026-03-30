<?php
require_once 'includes/functions.php';
// Xử lý đọc thông báo
if (daDangNhap()) {
    if (isset($_GET['doc_het'])) {
        danhDauDaDoc($_SESSION['user_id']);
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    }
    if (isset($_GET['doc_tb'])) {
        danhDauMotDaDoc((int)$_GET['doc_tb'], $_SESSION['user_id']);
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    }
}
// Chưa đăng nhập thì về login
yeuCauDangNhap();

$loi       = '';
$thanhCong = '';

// Cập nhật thông tin cá nhân
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cap_nhat'])) {
    $hoTen = trim($_POST['ho_ten'] ?? '');
    $sdt   = trim($_POST['so_dien_thoai'] ?? '');

    if (empty($hoTen) || empty($sdt)) {
        $loi = 'Vui lòng điền đầy đủ thông tin!';
    } else {
        capNhatProfile($_SESSION['user_id'], $hoTen, $sdt);
        $thanhCong = 'Cập nhật thông tin thành công!';
    }
}

// Đổi mật khẩu
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['doi_mk'])) {
    $mkCu  = $_POST['mat_khau_cu']  ?? '';
    $mkMoi = $_POST['mat_khau_moi'] ?? '';
    $nhapLai = $_POST['nhap_lai']   ?? '';

    if (empty($mkCu) || empty($mkMoi)) {
        $loi = 'Vui lòng điền đầy đủ!';
    } elseif (strlen($mkMoi) < 6) {
        $loi = 'Mật khẩu mới phải có ít nhất 6 ký tự!';
    } elseif ($mkMoi !== $nhapLai) {
        $loi = 'Mật khẩu nhập lại không khớp!';
    } else {
        $kq = doiMatKhau($_SESSION['user_id'], $mkCu, $mkMoi);
        if ($kq['ok']) {
            $thanhCong = $kq['msg'];
        } else {
            $loi = $kq['msg'];
        }
    }
}

// Lấy dữ liệu
$user    = layThongTinUser($_SESSION['user_id']);
$thongKe = thongKeCaNhan($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang cá nhân - SportBook</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: sans-serif; background: #f3f4f6; color: #374151; }

        .navbar {
            background: #16a34a;
            padding: 14px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar .logo { color: white; font-size: 22px; font-weight: bold; text-decoration: none; }
        .navbar .nav-links a { color: white; margin-left: 20px; text-decoration: none; font-size: 15px; }

        .container { max-width: 900px; margin: 32px auto; padding: 0 16px; }

        .page-title { margin-bottom: 24px; }
        .page-title h1 { font-size: 24px; font-weight: 800; color: #111827; margin-bottom: 4px; }
        .page-title p  { color: #6b7280; font-size: 14px; }

        /* Thống kê cá nhân */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 1px 4px rgba(0,0,0,.07);
            border: 1px solid #e5e7eb;
            text-align: center;
        }
        .stat-card .icon  { font-size: 26px; margin-bottom: 8px; }
        .stat-card .value { font-size: 26px; font-weight: 800; color: #111827; margin-bottom: 4px; }
        .stat-card .label { font-size: 12px; color: #6b7280; }

        /* Layout 2 cột */
        .layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 4px rgba(0,0,0,.07);
            border: 1px solid #e5e7eb;
        }
        .card h3 {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f3f4f6;
        }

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
            padding: 10px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
        }
        .form-group input:focus {
            outline: none;
            border-color: #16a34a;
        }
        .form-group input:disabled {
            background: #f9fafb;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .btn-submit {
            width: 100%;
            padding: 11px;
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-submit:hover { background: #15803d; }

        .alert-error {
            background: #fef2f2; color: #dc2626;
            border: 1px solid #fecaca;
            padding: 12px 16px; border-radius: 8px;
            margin-bottom: 20px; font-size: 14px;
        }
        .alert-success {
            background: #f0fdf4; color: #15803d;
            border: 1px solid #bbf7d0;
            padding: 12px 16px; border-radius: 8px;
            margin-bottom: 20px; font-size: 14px;
        }

        /* Avatar */
        .avatar-wrap {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            padding: 16px;
            background: #f0fdf4;
            border-radius: 10px;
        }
        .avatar {
            width: 60px; height: 60px;
            background: #16a34a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 800;
            color: white;
            flex-shrink: 0;
        }
        .avatar-info h4 { font-weight: 700; color: #111827; margin-bottom: 3px; }
        .avatar-info p  { font-size: 13px; color: #6b7280; }

        @media (max-width: 640px) {
            .layout { grid-template-columns: 1fr; }
            .stats  { grid-template-columns: repeat(2, 1fr); }
        }

        /* Chuông thông báo */
.thong-bao-wrap {
    position: relative;
    display: inline-block;
}

.thong-bao-btn {
    background: rgba(255,255,255,.15);
    border: none;
    border-radius: 8px;
    padding: 7px 10px;
    cursor: pointer;
    font-size: 18px;
    color: white;
    position: relative;
    transition: background .2s;
}
.thong-bao-btn:hover { background: rgba(255,255,255,.25); }

/* Số đỏ chưa đọc */
.so-chua-doc {
    position: absolute;
    top: -4px;
    right: -4px;
    background: #ef4444;
    color: white;
    font-size: 10px;
    font-weight: 700;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #16a34a;
}

/* Dropdown thông báo */
.thong-bao-dropdown {
    display: none;
    position: absolute;
    right: 0;
    top: calc(100% + 8px);
    background: white;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0,0,0,.15);
    width: 340px;
    max-height: 420px;
    overflow-y: auto;
    z-index: 999;
    border: 1px solid #e5e7eb;
}
.thong-bao-dropdown.show { display: block; }

.thong-bao-header {
    padding: 14px 16px;
    border-bottom: 1px solid #f3f4f6;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.thong-bao-header h4 {
    font-size: 14px;
    font-weight: 700;
    color: #111827;
}
.thong-bao-header a {
    font-size: 12px;
    color: #16a34a;
    text-decoration: none;
    font-weight: 600;
}

.thong-bao-item {
    padding: 12px 16px;
    border-bottom: 1px solid #f9fafb;
    transition: background .15s;
    cursor: pointer;
}
.thong-bao-item:hover { background: #f9fafb; }
.thong-bao-item.chua-doc { background: #f0fdf4; }
.thong-bao-item.chua-doc:hover { background: #dcfce7; }

.thong-bao-item h5 {
    font-size: 13px;
    font-weight: 700;
    color: #111827;
    margin-bottom: 4px;
}
.thong-bao-item p {
    font-size: 12px;
    color: #6b7280;
    line-height: 1.5;
}
.thong-bao-item .tg {
    font-size: 11px;
    color: #9ca3af;
    margin-top: 4px;
}

.thong-bao-empty {
    padding: 32px 16px;
    text-align: center;
    color: #9ca3af;
    font-size: 14px;
}
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">⚽ SportBook</a>
    <div class="nav-links">
        <a href="index.php">Trang chủ</a>
        <a href="lich-su.php">Lịch sử</a>
        <a href="profile.php">Cá nhân</a>
        <?php if (laAdmin()): ?>
            <a href="admin.php">Quản trị</a>
        <?php endif; ?>
        <a href="logout.php">Đăng xuất</a>
    </div>
</nav>

<div class="container">

    <div class="page-title">
        <h1>👤 Trang cá nhân</h1>
        <p>Quản lý thông tin và mật khẩu của bạn</p>
    </div>

    <?php if ($loi): ?>
        <div class="alert-error">❌ <?= e($loi) ?></div>
    <?php endif; ?>
    <?php if ($thanhCong): ?>
        <div class="alert-success">✅ <?= e($thanhCong) ?></div>
    <?php endif; ?>

    <!-- Thống kê cá nhân -->
    <div class="stats">
        <div class="stat-card">
            <div class="icon">📅</div>
            <div class="value"><?= $thongKe['tong_dat'] ?? 0 ?></div>
            <div class="label">Tổng lần đặt</div>
        </div>
        <div class="stat-card">
            <div class="icon">✅</div>
            <div class="value"><?= $thongKe['da_choi'] ?? 0 ?></div>
            <div class="label">Đã chơi</div>
        </div>
        <div class="stat-card">
            <div class="icon">❌</div>
            <div class="value"><?= $thongKe['da_huy'] ?? 0 ?></div>
            <div class="label">Đã hủy</div>
        </div>
        <div class="stat-card">
            <div class="icon">💰</div>
            <div class="value" style="font-size:16px">
                <?= number_format($thongKe['tong_tien'] ?? 0, 0, ',', '.') ?>đ
            </div>
            <div class="label">Tổng đã chi</div>
        </div>
    </div>

    <div class="layout">

        <!-- Cột trái: thông tin cá nhân -->
        <div class="card">
            <h3>📝 Thông tin cá nhân</h3>

            <!-- Avatar -->
            <div class="avatar-wrap">
                <div class="avatar">
                    <?= mb_substr($user['ho_ten'], 0, 1) ?>
                </div>
                <div class="avatar-info">
                    <h4><?= e($user['ho_ten']) ?></h4>
                    <p><?= e($user['email']) ?></p>
                </div>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label>👤 Họ và tên</label>
                    <input type="text" name="ho_ten"
                           value="<?= e($user['ho_ten']) ?>" required>
                </div>
                <div class="form-group">
                    <label>📧 Email (không thể đổi)</label>
                    <input type="email"
                           value="<?= e($user['email']) ?>" disabled>
                </div>
                <div class="form-group">
                    <label>📱 Số điện thoại</label>
                    <input type="tel" name="so_dien_thoai"
                           value="<?= e($user['so_dien_thoai']) ?>" required>
                </div>
                <div class="form-group">
                    <label>🗓️ Ngày tạo tài khoản</label>
                    <input type="text"
                           value="<?= date('d/m/Y', strtotime($user['ngay_tao'])) ?>" disabled>
                </div>
                <button type="submit" name="cap_nhat" class="btn-submit">
                    💾 Lưu thay đổi
                </button>
            </form>
        </div>

        <!-- Cột phải: đổi mật khẩu -->
        <div class="card">
            <h3>🔒 Đổi mật khẩu</h3>

            <div style="padding:14px;background:#fffbeb;border:1px solid #fde68a;border-radius:8px;font-size:13px;color:#92400e;margin-bottom:20px">
                ⚠️ Sau khi đổi mật khẩu, bạn cần đăng nhập lại bằng mật khẩu mới.
            </div>

            <form method="POST">
                <div class="form-group">
                    <label>🔑 Mật khẩu hiện tại</label>
                    <input type="password" name="mat_khau_cu"
                           placeholder="Nhập mật khẩu hiện tại" required>
                </div>
                <div class="form-group">
                    <label>🔒 Mật khẩu mới</label>
                    <input type="password" name="mat_khau_moi"
                           placeholder="Ít nhất 6 ký tự" required>
                </div>
                <div class="form-group">
                    <label>🔒 Nhập lại mật khẩu mới</label>
                    <input type="password" name="nhap_lai"
                           placeholder="Nhập lại mật khẩu mới" required>
                </div>
                <button type="submit" name="doi_mk" class="btn-submit">
                    🔄 Đổi mật khẩu
                </button>
            </form>
        </div>

    </div>
</div>
<script>
// Mở đóng dropdown chuông khi click
document.querySelector('.thong-bao-btn').addEventListener('click', function(e) {
    e.stopPropagation();
    document.querySelector('.thong-bao-dropdown').classList.toggle('show');
});

// Bấm ra ngoài thì đóng dropdown
document.addEventListener('click', function() {
    document.querySelector('.thong-bao-dropdown').classList.remove('show');
});

// Bấm vào dropdown thì không đóng
document.querySelector('.thong-bao-dropdown').addEventListener('click', function(e) {
    e.stopPropagation();
});
</script>
</body>
</html>