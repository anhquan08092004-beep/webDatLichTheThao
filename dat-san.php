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
// Chưa đăng nhập thì về trang login
yeuCauDangNhap();

// Lấy id sân từ URL
$sanId = isset($_GET['san_id']) ? (int)$_GET['san_id'] : 0;
$san   = laySanTheoId($sanId);

// Không tìm thấy sân thì về trang chủ
if (!$san) {
    header('Location: index.php');
    exit;
}

$loi       = '';
$thanhCong = '';
$ngayChon   = $_GET['ngay'] ?? date('Y-m-d', strtotime('+1 day'));
$gioDaDat   = layGioDaDat($sanId, $ngayChon);

// Khi bấm Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ngay    = $_POST['ngay_dat']     ?? '';
    $gio     = $_POST['gio_bat_dau']  ?? '';
    $soGio   = (float)($_POST['so_gio'] ?? 1);

    if (empty($ngay) || empty($gio)) {
        $loi = 'Vui lòng chọn ngày và giờ bắt đầu!';
    } else {
        $kq = datSan($_SESSION['user_id'], $sanId, $ngay, $gio, $soGio);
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
    <title>Đặt sân - <?= e($san['ten_san']) ?></title>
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

        /* Layout 2 cột */
        .layout {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 24px;
            align-items: start;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
            margin-bottom: 20px;
        }
        .card h3 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 18px;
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
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #16a34a;
        }

        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        /* Chọn giờ */
        .gio-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
        }
        .gio-btn {
    padding: 9px 4px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    background: white;
    font-family: inherit;
    text-align: center;
    transition: all .15s;
    color: #374151;
}
.gio-btn:hover        { border-color: #16a34a; color: #16a34a; }
.gio-btn.active       { background: #16a34a; border-color: #16a34a; color: white; }

/* Giờ còn trống — viền xanh nhạt */
.gio-btn.trong {
    border-color: #bbf7d0;
    background: #f0fdf4;
    color: #15803d;
}
.gio-btn.trong:hover  { border-color: #16a34a; background: #dcfce7; }

/* Giờ đã bị đặt — màu đỏ, không bấm được */
.gio-btn.da-dat {
    border-color: #fecaca;
    background: #fef2f2;
    color: #f87171;
    cursor: not-allowed;
    opacity: 0.7;
}

/* Chú thích màu */
.chu-thich {
    display: flex;
    gap: 16px;
    margin-bottom: 12px;
    font-size: 13px;
}
.chu-thich span {
    display: flex;
    align-items: center;
    gap: 6px;
}
.dot {
    width: 12px; height: 12px;
    border-radius: 3px;
    display: inline-block;
}
.dot-trong  { background: #f0fdf4; border: 2px solid #bbf7d0; }
.dot-dat    { background: #fef2f2; border: 2px solid #fecaca; }
.dot-chon   { background: #16a34a; }

        /* Tóm tắt bên phải */
        .summary-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
            position: sticky;
            top: 20px;
        }
        .summary-card h3 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f3f4f6;
        }
        .san-info { display: flex; gap: 12px; margin-bottom: 18px; }
        .san-info img { width: 60px; height: 60px; border-radius: 8px; object-fit: cover; }
        .san-info h4 { font-size: 14px; font-weight: 700; margin-bottom: 4px; }
        .san-info p  { font-size: 12px; color: #9ca3af; }

        .price-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 16px;
        }
        .price-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            padding: 3px 0;
            color: #6b7280;
        }
        .price-row.total {
            border-top: 1px solid #86efac;
            margin-top: 10px;
            padding-top: 10px;
            font-size: 17px;
            font-weight: 800;
            color: #15803d;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-submit:hover { background: #15803d; }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 10px;
            padding: 10px;
            background: #f3f4f6;
            color: #374151;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        .btn-back:hover { background: #e5e7eb; }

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

    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> › <?= e($san['ten_san']) ?>
    </div>

    <?php if ($loi): ?>
        <div class="alert-error">❌ <?= e($loi) ?></div>
    <?php endif; ?>

    <?php if ($thanhCong): ?>
        <div class="alert-success">
            ✅ <?= e($thanhCong) ?> —
            <a href="lich-su.php">Xem lịch sử đặt sân</a>
        </div>
    <?php endif; ?>

    <form method="POST" id="form-dat-san">
        <input type="hidden" name="gio_bat_dau" id="gio_input">

        <div class="layout">
            <!-- Cột trái -->
            <div>
                <!-- Chọn ngày & thời gian -->
                <div class="card">
                    <h3>📅 Chọn lịch chơi</h3>
                    <div class="row-2">
                        <div class="form-group">
                            <label>Ngày đặt sân</label>
                           <input type="date" name="ngay_dat"
                                min="<?= date('Y-m-d') ?>"
                                value="<?= e($ngayChon) ?>"
                                required>
                        </div>
                        <div class="form-group">
                            <label>Số giờ chơi</label>
                            <select name="so_gio" id="so-gio">
                                <option value="1">1 giờ</option>
                                <option value="1.5">1.5 giờ</option>
                                <option value="2" selected>2 giờ</option>
                                <option value="3">3 giờ</option>
                            </select>
                        </div>
                    </div>

                   <div class="form-group">
    <label>⏰ Chọn giờ bắt đầu</label>

    <!-- Chú thích màu -->
    <div class="chu-thich">
        <span><i class="dot dot-trong"></i> Còn trống</span>
        <span><i class="dot dot-dat"></i> Đã đặt</span>
        <span><i class="dot dot-chon"></i> Đang chọn</span>
    </div>

    <div class="gio-grid" id="gio-grid">
        <?php
        $slots = ['06:00','07:00','08:00','09:00','10:00',
                  '11:00','13:00','14:00','15:00','16:00',
                  '17:00','18:00','19:00','20:00','21:00'];

        foreach ($slots as $slot):
            // Cắt bỏ giây để so sánh: "08:00:00" → "08:00"
            $daDat = in_array($slot . ':00', $gioDaDat);
        ?>
        <button
            type="button"
            class="gio-btn <?= $daDat ? 'da-dat' : 'trong' ?>"
            <?= $daDat ? 'disabled title="Giờ này đã có người đặt"' : '' ?>
            <?= !$daDat ? "onclick=\"chonGio(this, '$slot')\"" : '' ?>
        >
            <?= $slot ?>
            <?= $daDat ? '<br><small>Đã đặt</small>' : '' ?>
        </button>
        <?php endforeach; ?>
    </div>
</div>
                </div>

                <!-- Thông tin người đặt -->
                <div class="card">
                    <h3>👤 Người đặt sân</h3>
                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:14px;font-size:14px;color:#15803d">
                        ✅ Đặt với tài khoản:
                        <strong><?= e($_SESSION['ho_ten']) ?></strong>
                    </div>
                </div>
            </div>

            <!-- Cột phải: tóm tắt -->
            <div class="summary-card">
                <h3>🧾 Tóm tắt đặt sân</h3>

                <div class="san-info">
                    <img src="<?= e($san['anh']) ?>" alt="">
                    <div>
                        <h4><?= e($san['ten_san']) ?></h4>
                        <p><?= e($san['ten_loai']) ?></p>
                    </div>
                </div>

                <div class="price-box">
                    <div class="price-row">
                        <span>Giá sân</span>
                        <span><?= number_format($san['gia_gio'], 0, ',', '.') ?>đ/giờ</span>
                    </div>
                    <div class="price-row">
                        <span>Số giờ</span>
                        <span id="sum-so-gio">2 giờ</span>
                    </div>
                    <div class="price-row">
                        <span>Giờ bắt đầu</span>
                        <span id="sum-gio">Chưa chọn</span>
                    </div>
                    <div class="price-row total">
                        <span>Tổng tiền</span>
                        <span id="sum-tong"><?= number_format($san['gia_gio'] * 2, 0, ',', '.') ?>đ</span>
                    </div>
                </div>

                <button type="submit" class="btn-submit">🏟️ Xác nhận đặt sân</button>
                <a href="index.php" class="btn-back">← Quay lại</a>
            </div>
        </div>
    </form>

</div>

<script>
const giaGio = <?= $san['gia_gio'] ?>;

function chonGio(el, gio) {
    // Bỏ active tất cả nút cũ
    document.querySelectorAll('.gio-btn').forEach(b => b.classList.remove('active'));
    // Active nút vừa chọn
    el.classList.add('active');
    // Gán vào hidden input
    document.getElementById('gio_input').value = gio;
    document.getElementById('sum-gio').textContent = gio;
    tinhTien();
}

function tinhTien() {
    const soGio = parseFloat(document.getElementById('so-gio').value);
    document.getElementById('sum-so-gio').textContent = soGio + ' giờ';
    const tong = giaGio * soGio;
    document.getElementById('sum-tong').textContent = tong.toLocaleString('vi-VN') + 'đ';
}

document.getElementById('so-gio').addEventListener('change', tinhTien);

// Kiểm tra trước khi submit
document.getElementById('form-dat-san').addEventListener('submit', function(e) {
    const gio = document.getElementById('gio_input').value;
    if (!gio) {
        e.preventDefault();
        alert('⏰ Bạn chưa chọn giờ bắt đầu nhé!');
    }
});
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