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

// Xử lý hủy đặt sân
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['huy_id'])) {
    $huyId = (int)$_POST['huy_id'];
    $ok    = huyDatSan($huyId, $_SESSION['user_id']);

    if ($ok) {
        $thanhCong = 'Đã hủy đặt sân thành công!';
    } else {
        $loi = 'Không thể hủy lịch này. Chỉ hủy được khi đang chờ xác nhận!';
    }
}


// Xử lý gửi đánh giá
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gui_danh_gia'])) {
    $datSanId = (int)($_POST['dat_san_id'] ?? 0);
    $sanId    = (int)($_POST['san_id']     ?? 0);
    $soSao    = (int)($_POST['so_sao']     ?? 5);
    $nhanXet  = trim($_POST['nhan_xet']    ?? '');

    $kq = guiDanhGia($_SESSION['user_id'], $sanId, $datSanId, $soSao, $nhanXet);
    if ($kq['ok']) {
        $thanhCong = $kq['msg'];
    } else {
        $loi = $kq['msg'];
    }
}
// Tự động cập nhật trạng thái
tuDongHoanThanh();
// Lấy lịch sử
$lichSu = layLichSu($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử đặt sân - SportBook</title>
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

        .container { max-width: 850px; margin: 32px auto; padding: 0 16px; }

        .page-title { margin-bottom: 24px; }
        .page-title h1 { font-size: 24px; font-weight: 800; color: #111827; margin-bottom: 4px; }
        .page-title p  { color: #6b7280; font-size: 14px; }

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

        /* Danh sách lịch sử */
        .list { display: flex; flex-direction: column; gap: 14px; }

        .item {
            background: white;
            border-radius: 12px;
            padding: 18px 20px;
            box-shadow: 0 1px 4px rgba(0,0,0,.07);
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .item-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .item-info { flex: 1; }
        .item-info h4 { font-size: 15px; font-weight: 700; color: #111827; margin-bottom: 5px; }
        .item-info p  { font-size: 13px; color: #6b7280; line-height: 1.7; }

        .item-right { text-align: right; flex-shrink: 0; }
        .item-gia   { font-size: 18px; font-weight: 800; color: #15803d; margin-bottom: 6px; }

        /* Badge trạng thái */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-cho    { background: #fef9c3; color: #a16207; }
        .badge-xn     { background: #f0fdf4; color: #15803d; }
        .badge-ht     { background: #eff6ff; color: #1d4ed8; }
        .badge-huy    { background: #fef2f2; color: #dc2626; }

        /* Nút hủy */
        .btn-huy {
            display: inline-block;
            margin-top: 8px;
            padding: 5px 12px;
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-huy:hover { background: #fee2e2; }

        /* Empty state */
        .empty {
            text-align: center;
            padding: 64px 24px;
            color: #9ca3af;
        }
        .empty .icon { font-size: 56px; margin-bottom: 16px; }
        .empty h3    { font-size: 20px; color: #6b7280; margin-bottom: 8px; }
        .empty p     { font-size: 14px; margin-bottom: 24px; }
        .btn-green {
            display: inline-block;
            padding: 10px 24px;
            background: #16a34a;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }
        /* Form đánh giá */
.danh-gia-form {
    display: none;
    margin-top: 12px;
    padding: 16px;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 10px;
}
.danh-gia-form.show { display: block; }
.danh-gia-form h4 {
    font-size: 14px;
    font-weight: 700;
    color: #15803d;
    margin-bottom: 12px;
}

/* Chọn sao */
.sao-wrap {
    display: flex;
    gap: 6px;
    margin-bottom: 12px;
    flex-direction: row-reverse;
    justify-content: flex-end;
}
.sao-wrap input[type="radio"] { display: none; }
.sao-wrap label {
    font-size: 28px;
    cursor: pointer;
    color: #d1d5db;
    transition: color .15s;
}
.sao-wrap label:hover,
.sao-wrap label:hover ~ label,
.sao-wrap input:checked ~ label { color: #fbbf24; }

/* Nút đánh giá */
.btn-danh-gia {
    display: inline-block;
    margin-top: 8px;
    padding: 5px 12px;
    background: #fffbeb;
    color: #d97706;
    border: 1px solid #fde68a;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
}
.btn-danh-gia:hover { background: #fef3c7; }

.btn-gui-dg {
    padding: 8px 20px;
    background: #16a34a;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
}
.btn-gui-dg:hover { background: #15803d; }

.btn-dong-dg {
    padding: 8px 16px;
    background: #f3f4f6;
    color: #374151;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    margin-left: 8px;
}

textarea.form-control {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 14px;
    font-family: inherit;
    resize: vertical;
    min-height: 80px;
}
textarea.form-control:focus {
    outline: none;
    border-color: #16a34a;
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
        <a href="lich-su.php">Lịch sử</a>
<a href="profile.php">👤 <?= e($_SESSION['ho_ten']) ?></a>
<a href="logout.php">Đăng xuất</a>
    </div>
</nav>

<div class="container">

    <div class="page-title">
        <h1>📅 Lịch sử đặt sân</h1>
        <p>Xin chào <strong><?= e($_SESSION['ho_ten']) ?></strong> — đây là tất cả lịch đặt của bạn</p>
    </div>

    <?php if ($loi): ?>
        <div class="alert-error">❌ <?= e($loi) ?></div>
    <?php endif; ?>

    <?php if ($thanhCong): ?>
        <div class="alert-success">✅ <?= e($thanhCong) ?></div>
    <?php endif; ?>

    <?php if (empty($lichSu)): ?>
    <!-- Chưa có lịch sử -->
    <div class="empty">
        <div class="icon">📭</div>
        <h3>Chưa có lịch sử đặt sân</h3>
        <p>Hãy đặt sân đầu tiên của bạn nào!</p>
        <a href="index.php" class="btn-green">🏟️ Tìm sân ngay</a>
    </div>

    <?php else: ?>
    <!-- Có lịch sử -->
    <div class="list">
        <?php foreach ($lichSu as $item):

            // Icon theo loại sân
            $icons = ['Bóng Đá' => '⚽', 'Cầu Lông' => '🏸', 'Pickleball' => '🏓'];
            $iconBg = ['Bóng Đá' => '#dcfce7', 'Cầu Lông' => '#dbeafe', 'Pickleball' => '#ffedd5'];
            $icon = $icons[$item['ten_loai']] ?? '🏅';
            $bg   = $iconBg[$item['ten_loai']] ?? '#f3f4f6';

            // Badge trạng thái
            $badgeClass = match($item['trang_thai']) {
                'cho_xac_nhan' => 'badge-cho',
                'da_xac_nhan'  => 'badge-xn',
                'hoan_thanh'   => 'badge-ht',
                'da_huy'       => 'badge-huy',
                default        => ''
            };
            $badgeText = match($item['trang_thai']) {
                'cho_xac_nhan' => 'Chờ xác nhận',
                'da_xac_nhan'  => 'Đã xác nhận',
                'hoan_thanh'   => 'Hoàn thành',
                'da_huy'       => 'Đã hủy',
                default        => ''
            };
        ?>
        <div class="item">
            <div class="item-icon" style="background:<?= $bg ?>">
                <?= $icon ?>
            </div>
            <div class="item-info">
                <h4><?= e($item['ten_san']) ?></h4>
                <p>
                    📍 <?= e($item['dia_chi']) ?><br>
                    🗓️ <?= formatNgay($item['ngay_dat']) ?>
                    &nbsp;·&nbsp;
                    ⏰ <?= substr($item['gio_bat_dau'], 0, 5) ?>
                    &nbsp;·&nbsp;
                    ⏱️ <?= $item['so_gio'] ?> giờ
                </p>
            </div>
            <div class="item-right">
                <div class="item-gia"><?= formatTien($item['tong_tien']) ?></div>
                <span class="badge <?= $badgeClass ?>"><?= $badgeText ?></span>

                <?php if ($item['trang_thai'] === 'cho_xac_nhan'): ?>
    <form method="POST" onsubmit="return confirm('Bạn chắc muốn hủy không?')">
        <input type="hidden" name="huy_id" value="<?= $item['id'] ?>">
        <button type="submit" class="btn-huy">Hủy đặt</button>
    </form>

<?php elseif ($item['trang_thai'] === 'hoan_thanh'): ?>
    <?php if (daDanhGia($item['id'])): ?>
        <span style="font-size:12px;color:#16a34a">⭐ Đã đánh giá</span>
    <?php else: ?>
        <button class="btn-danh-gia"
                onclick="moFormDanhGia(<?= $item['id'] ?>)">
            ⭐ Viết đánh giá
        </button>
    <?php endif; ?>
<?php endif; ?>
           </div>

<!-- Form đánh giá — chỉ hiện khi bấm nút -->
<?php if ($item['trang_thai'] === 'hoan_thanh' && !daDanhGia($item['id'])): ?>
<div class="danh-gia-form" id="form-dg-<?= $item['id'] ?>">
    <h4>⭐ Đánh giá sân <?= e($item['ten_san']) ?></h4>
    <form method="POST">
        <input type="hidden" name="dat_san_id" value="<?= $item['id'] ?>">
        <input type="hidden" name="san_id"     value="<?= $item['san_id'] ?>">

        <!-- Chọn sao -->
        <div style="margin-bottom:10px">
            <label style="font-size:13px;font-weight:600;color:#374151;display:block;margin-bottom:6px">
                Chọn số sao
            </label>
            <div class="sao-wrap">
                <?php for ($s = 5; $s >= 1; $s--): ?>
                <input type="radio" name="so_sao"
                       id="sao-<?= $item['id'] ?>-<?= $s ?>"
                       value="<?= $s ?>"
                       <?= $s === 5 ? 'checked' : '' ?>>
                <label for="sao-<?= $item['id'] ?>-<?= $s ?>">★</label>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Nhận xét -->
        <div style="margin-bottom:12px">
            <label style="font-size:13px;font-weight:600;color:#374151;display:block;margin-bottom:6px">
                Nhận xét của bạn
            </label>
            <textarea name="nhan_xet" class="form-control"
                      placeholder="Sân sạch sẽ, nhân viên nhiệt tình...">
            </textarea>
        </div>

        <button type="submit" name="gui_danh_gia" class="btn-gui-dg">
            Gửi đánh giá
        </button>
        <button type="button" class="btn-dong-dg"
                onclick="dongFormDanhGia(<?= $item['id'] ?>)">
            Hủy
        </button>
    </form>
</div>
<?php endif; ?>
            </div>  
            <?php endforeach; ?> 
            </div> 
            <?php endif; ?>
</div>
<script>
function moFormDanhGia(id) {
    // Đóng tất cả form khác
    document.querySelectorAll('.danh-gia-form').forEach(f => f.classList.remove('show'));
    // Mở form của item này
    document.getElementById('form-dg-' + id).classList.add('show');
    // Cuộn xuống form
    document.getElementById('form-dg-' + id).scrollIntoView({ behavior: 'smooth' });
}

function dongFormDanhGia(id) {
    document.getElementById('form-dg-' + id).classList.remove('show');
}
</script>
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