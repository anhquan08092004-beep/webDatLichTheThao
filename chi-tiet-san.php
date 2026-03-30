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
$sanId = isset($_GET['san_id']) ? (int)$_GET['san_id'] : 0;
$san   = laySanTheoId($sanId);

// Không tìm thấy sân thì về trang chủ
if (!$san) {
    header('Location: index.php');
    exit;
}

// Lấy danh sách đánh giá
$danhGia = layDanhGiaSan($sanId);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($san['ten_san']) ?> - SportBook</title>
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

        .breadcrumb { font-size: 13px; color: #9ca3af; margin-bottom: 20px; }
        .breadcrumb a { color: #16a34a; text-decoration: none; }

        /* Thông tin sân */
        .san-header {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
            margin-bottom: 24px;
        }
        .san-header img {
            width: 100%;
            height: 280px;
            object-fit: cover;
        }
        .san-header-body { padding: 24px; }
        .san-header-body h1 {
            font-size: 24px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 10px;
        }
        .san-meta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }
        .san-meta span {
            font-size: 14px;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .san-gia {
            font-size: 26px;
            font-weight: 800;
            color: #15803d;
            margin-bottom: 16px;
        }
        .san-gia span { font-size: 14px; font-weight: 400; color: #9ca3af; }

        .btn-dat {
            display: inline-block;
            padding: 12px 32px;
            background: #16a34a;
            color: white;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
        }
        .btn-dat:hover { background: #15803d; color: white; }

        /* Sao trung bình */
        .rating-big {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .rating-big .so { font-size: 42px; font-weight: 800; color: #d97706; }
        .rating-big .sao { font-size: 24px; color: #fbbf24; }
        .rating-big .tong { font-size: 13px; color: #92400e; margin-top: 4px; }

        /* Danh sách đánh giá */
        .dg-section h2 {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 16px;
        }
        .dg-list { display: flex; flex-direction: column; gap: 14px; }

        .dg-item {
            background: white;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
            border: 1px solid #e5e7eb;
        }
        .dg-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .dg-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .dg-avatar {
            width: 36px; height: 36px;
            background: #16a34a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
        }
        .dg-user-name { font-weight: 700; font-size: 14px; color: #111827; }
        .dg-user-date { font-size: 12px; color: #9ca3af; }
        .dg-sao { color: #fbbf24; font-size: 16px; }
        .dg-nhan-xet { font-size: 14px; color: #4b5563; line-height: 1.6; }

        /* Không có đánh giá */
        .empty-dg {
            text-align: center;
            padding: 40px;
            color: #9ca3af;
            background: white;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }
        .empty-dg .icon { font-size: 40px; margin-bottom: 12px; }
        .empty-dg p { font-size: 14px; }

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
       <?php if (daDangNhap()): ?>
    <a href="lich-su.php">Lịch sử</a>
    <a href="profile.php">👤 <?= e($_SESSION['ho_ten']) ?></a>

    <?php
    // Lấy thông báo
    $soTB     = demThongBaoChuaDoc($_SESSION['user_id']);
    $dsThongBao = layThongBao($_SESSION['user_id']);
    ?>

    <!-- Chuông thông báo -->
    <div class="thong-bao-wrap">
        <button class="thong-bao-btn">
            🔔
            <?php if ($soTB > 0): ?>
            <span class="so-chua-doc"><?= $soTB > 9 ? '9+' : $soTB ?></span>
            <?php endif; ?>
        </button>

        <div class="thong-bao-dropdown">
            <div class="thong-bao-header">
                <h4>🔔 Thông báo <?= $soTB > 0 ? "($soTB chưa đọc)" : '' ?></h4>
                <?php if (!empty($dsThongBao)): ?>
                <a href="?doc_het=1">Đọc hết</a>
                <?php endif; ?>
            </div>

            <?php if (empty($dsThongBao)): ?>
            <div class="thong-bao-empty">
                Chưa có thông báo nào 📭
            </div>
            <?php else: ?>
                <?php foreach ($dsThongBao as $tb): ?>
                <a href="?doc_tb=<?= $tb['id'] ?>" style="text-decoration:none">
                    <div class="thong-bao-item <?= $tb['da_doc'] ? '' : 'chua-doc' ?>">
                        <h5><?= e($tb['tieu_de']) ?></h5>
                        <p><?= e($tb['noi_dung']) ?></p>
                        <div class="tg">
                            🕐 <?= date('d/m/Y H:i', strtotime($tb['ngay_tao'])) ?>
                            <?= !$tb['da_doc'] ? ' · <strong style="color:#16a34a">Mới</strong>' : '' ?>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
            <?php if (laAdmin()): ?>
                <a href="admin.php">Quản trị</a>
            <?php endif; ?>
            <a href="logout.php">Đăng xuất</a>
        <?php else: ?>
            <a href="login.php">Đăng nhập</a>
            <a href="register.php">Đăng ký</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">

    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> ›
        <a href="index.php?loai=<?= $san['loai_san_id'] ?>"><?= e($san['ten_loai']) ?></a> ›
        <?= e($san['ten_san']) ?>
    </div>

    <!-- Thông tin sân -->
    <div class="san-header">
        <img src="<?= e($san['anh']) ?>" alt="<?= e($san['ten_san']) ?>">
        <div class="san-header-body">
            <h1><?= e($san['ten_san']) ?></h1>
            <div class="san-meta">
                <span>📍 <?= e($san['dia_chi']) ?></span>
                <span>🏅 <?= e($san['ten_loai']) ?></span>
                <span>⭐ <?= $san['danh_gia'] ?>/5 (<?= $san['so_luong_danh_gia'] ?> đánh giá)</span>
            </div>
            <div class="san-gia">
                <?= number_format($san['gia_gio'], 0, ',', '.') ?>đ
                <span>/giờ</span>
            </div>
            <?php if (daDangNhap()): ?>
                <a href="dat-san.php?san_id=<?= $san['id'] ?>" class="btn-dat">
                    🏟️ Đặt sân ngay
                </a>
            <?php else: ?>
                <a href="login.php" class="btn-dat">
                    🔐 Đăng nhập để đặt sân
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Đánh giá -->
    <div class="dg-section">
        <h2>⭐ Đánh giá từ người dùng</h2>

        <?php if (!empty($danhGia)): ?>

        <!-- Tổng quan đánh giá -->
        <div class="rating-big">
            <div class="so"><?= $san['danh_gia'] ?></div>
            <div>
                <div class="sao">
                    <?php
                    $soSao = round($san['danh_gia']);
                    for ($i = 1; $i <= 5; $i++) {
                        echo $i <= $soSao ? '★' : '☆';
                    }
                    ?>
                </div>
                <div class="tong"><?= $san['so_luong_danh_gia'] ?> lượt đánh giá</div>
            </div>
        </div>

        <!-- Danh sách đánh giá -->
        <div class="dg-list">
            <?php foreach ($danhGia as $dg): ?>
            <div class="dg-item">
                <div class="dg-item-header">
                    <div class="dg-user">
                        <div class="dg-avatar">
                            <?= mb_substr($dg['ho_ten'], 0, 1) ?>
                        </div>
                        <div>
                            <div class="dg-user-name"><?= e($dg['ho_ten']) ?></div>
                            <div class="dg-user-date">
                                <?= date('d/m/Y', strtotime($dg['ngay_tao'])) ?>
                            </div>
                        </div>
                    </div>
                    <div class="dg-sao">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?= $i <= $dg['so_sao'] ? '★' : '☆' ?>
                        <?php endfor; ?>
                    </div>
                </div>
                <?php if ($dg['nhan_xet']): ?>
                <div class="dg-nhan-xet">"<?= e($dg['nhan_xet']) ?>"</div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <?php else: ?>
        <div class="empty-dg">
            <div class="icon">💬</div>
            <p>Chưa có đánh giá nào cho sân này.<br>Hãy là người đầu tiên đánh giá!</p>
        </div>
        <?php endif; ?>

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