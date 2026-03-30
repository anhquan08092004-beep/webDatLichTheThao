<?php
require_once 'includes/functions.php';

// Chưa đăng nhập hoặc không phải admin thì đá ra
yeuCauDangNhap();
if (!laAdmin()) {
    header('Location: index.php');
    exit;
}

// Xử lý đọc thông báo — phải đặt TRƯỚC khi render HTML
if (isset($_GET['doc_het'])) {
    danhDauDaDoc($_SESSION['user_id']);
    header('Location: admin.php');
    exit;
}
if (isset($_GET['doc_tb'])) {
    danhDauMotDaDoc((int)$_GET['doc_tb'], $_SESSION['user_id']);
    header('Location: admin.php');
    exit;
}
$soTB       = demThongBaoChuaDoc($_SESSION['user_id']);
$dsThongBao = layThongBao($_SESSION['user_id']);

// Lấy dữ liệu thống kê
$tongSan    = getDB_query("SELECT COUNT(*) as tong FROM san")->fetch()['tong'];
$tongNguoi  = getDB_query("SELECT COUNT(*) as tong FROM users WHERE vai_tro = 'user'")->fetch()['tong'];
$choXacNhan = getDB_query("SELECT COUNT(*) as tong FROM dat_san WHERE trang_thai = 'cho_xac_nhan'")->fetch()['tong'];
$doanhThu   = getDB_query("SELECT SUM(tong_tien) as tong FROM dat_san WHERE trang_thai != 'da_huy'")->fetch()['tong'] ?? 0;

// Lấy danh sách người dùng và đặt sân
$nguoiDung = layTatCaNguoiDung();
$dsDatSan  = layTatCaDatSan();

$thongBao = '';
$loiAdmin = '';

// Xác nhận đặt sân
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['xac_nhan_id'])) {
    global $pdo;
    $datSanId = (int)$_POST['xac_nhan_id'];

    // Cập nhật trạng thái
    $stmt = $pdo->prepare("UPDATE dat_san SET trang_thai = 'da_xac_nhan' WHERE id = ?");
    $stmt->execute([$datSanId]);

    // Lấy thông tin đặt sân để tạo thông báo
    $stmt = $pdo->prepare("
        SELECT d.*, s.ten_san, u.ho_ten
        FROM dat_san d
        JOIN san s ON d.san_id = s.id
        JOIN users u ON d.user_id = u.id
        WHERE d.id = ?
    ");
    $stmt->execute([$datSanId]);
    $datSan = $stmt->fetch();

    if ($datSan) {
        // Tạo thông báo cho người dùng
        taoThongBao(
            $datSan['user_id'],
            '✅ Đặt sân đã được xác nhận!',
            'Lịch đặt sân ' . $datSan['ten_san'] . ' vào ngày ' . 
            formatNgay($datSan['ngay_dat']) . ' lúc ' . 
            substr($datSan['gio_bat_dau'], 0, 5) . ' đã được xác nhận. Chúc bạn chơi vui!',
            $datSanId
        );
    }

    header('Location: admin.php?tab=dat-san#don-' . $datSanId);
    exit;
}

// Thêm sân mới
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['them_san'])) {
    $tenSan    = trim($_POST['ten_san']    ?? '');
    $diaChi    = trim($_POST['dia_chi']    ?? '');
    $giaGio    = (int)($_POST['gia_gio']   ?? 0);
    $anh       = trim($_POST['anh']        ?? '');
    $loaiSanId = (int)($_POST['loai_san_id'] ?? 0);

    if (empty($tenSan) || empty($diaChi) || $giaGio <= 0 || $loaiSanId <= 0) {
        $loiAdmin = 'Vui lòng điền đầy đủ thông tin sân!';
    } else {
        themSan($tenSan, $diaChi, $giaGio, $anh, $loaiSanId);
        $thongBao = 'Thêm sân thành công!';
    }
}

// Sửa sân
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sua_san'])) {
    $id        = (int)($_POST['san_id']      ?? 0);
    $tenSan    = trim($_POST['ten_san']       ?? '');
    $diaChi    = trim($_POST['dia_chi']       ?? '');
    $giaGio    = (int)($_POST['gia_gio']      ?? 0);
    $anh       = trim($_POST['anh']           ?? '');
    $loaiSanId = (int)($_POST['loai_san_id']  ?? 0);

    if (empty($tenSan) || empty($diaChi) || $giaGio <= 0) {
        $loiAdmin = 'Vui lòng điền đầy đủ thông tin!';
    } else {
        suaSan($id, $tenSan, $diaChi, $giaGio, $anh, $loaiSanId);
        $thongBao = 'Cập nhật sân thành công!';
    }
}

// Xóa sân
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['xoa_san'])) {
    $id = (int)($_POST['san_id'] ?? 0);
    $kq = xoaSan($id);
    if ($kq['ok']) {
        $thongBao = $kq['msg'];
    } else {
        $loiAdmin = $kq['msg'];
    }
}

// Lấy danh sách sân cho tab quản lý
$dsSanAdmin = layDanhSachSan();
$loaiSanList = layLoaiSan();
// Lấy dữ liệu cho biểu đồ
$dt7Ngay  = doanhThu7Ngay();
$topSan   = topSanDatNhieu();
$tiLe     = tiLeMon();

// Chuyển sang JSON để dùng trong JavaScript
$chartNhan   = json_encode(array_column($dt7Ngay, 'ngay'));
$chartTien   = json_encode(array_column($dt7Ngay, 'tong'));
$chartTopTen = json_encode(array_column($topSan, 'ten_san'));
$chartTopSo  = json_encode(array_column($topSan, 'so_luot'));
$chartTiTen  = json_encode(array_column($tiLe, 'ten_loai'));
$chartTiSo   = json_encode(array_column($tiLe, 'so_luot'));
// Admin reply tin nhắn
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_chat'])) {
    $userId  = (int)($_POST['chat_user_id'] ?? 0);
    $noiDung = trim($_POST['noi_dung_reply'] ?? '');

    if ($userId && !empty($noiDung)) {
        guiTinNhan($userId, 'admin', $noiDung);

        // Thông báo cho user
        taoThongBao(
            $userId,
            '💬 Admin đã trả lời bạn!',
            $noiDung
        );

        // Đánh dấu đã đọc tin của user
        danhDauChatDaDoc($userId);
    }
    header('Location: admin.php?tab=chat&user=' . $userId);
    exit;
}

// Đánh dấu đã đọc khi admin mở chat của user
if (isset($_GET['tab']) && $_GET['tab'] === 'chat' && isset($_GET['user'])) {
    danhDauChatDaDoc((int)$_GET['user']);
}

// Lấy danh sách chat
$dsChat      = layDanhSachChat();
$tinChuaDoc  = demTinChuaDoc();
$userChatId  = (int)($_GET['user'] ?? 0);
$lichSuChatAdmin = $userChatId ? layLichSuChat($userChatId) : [];
// Tab đang active
$tabActive = $_GET['tab'] ?? 'dat-san';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản trị - SportBook</title>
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
.navbar .nav-links {
    display: flex;
    align-items: center;
    gap: 8px;
}
.navbar .nav-links a { color: white; margin-left: 20px; text-decoration: none; font-size: 15px; }
        .container { max-width: 1100px; margin: 32px auto; padding: 0 16px; }

        .page-title { margin-bottom: 24px; }
        .page-title h1 { font-size: 24px; font-weight: 800; color: #111827; margin-bottom: 4px; }
        .page-title p  { color: #6b7280; font-size: 14px; }

        /* Thống kê */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 4px rgba(0,0,0,.07);
            border: 1px solid #e5e7eb;
        }
        .stat-card .label { font-size: 13px; color: #6b7280; margin-bottom: 8px; }
        .stat-card .value { font-size: 28px; font-weight: 800; color: #111827; }
        .stat-card .icon  { font-size: 28px; float: right; }

        /* Tabs */
        .tabs {
            display: flex;
            border-bottom: 2px solid #e5e7eb;
            margin-bottom: 20px;
            gap: 4px;
        }
        .tab {
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            color: #6b7280;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            transition: all .15s;
            background: none;
            border-top: none;
            border-left: none;
            border-right: none;
            font-family: inherit;
        }
        .tab:hover  { color: #16a34a; }
        .tab.active { color: #16a34a; border-bottom-color: #16a34a; }
        .tab-content         { display: none; }
        .tab-content.active  { display: block; }

        /* Bảng dữ liệu */
        .table-wrap {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,.07);
            border: 1px solid #e5e7eb;
            overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th {
            background: #f9fafb;
            padding: 11px 14px;
            text-align: left;
            font-weight: 600;
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
            border-bottom: 1px solid #e5e7eb;
        }
        td {
            padding: 13px 14px;
            border-bottom: 1px solid #f3f4f6;
            color: #374151;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f9fafb; }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-cho  { background: #fef9c3; color: #a16207; }
        .badge-xn   { background: #f0fdf4; color: #15803d; }
        .badge-ht   { background: #eff6ff; color: #1d4ed8; }
        .badge-huy  { background: #fef2f2; color: #dc2626; }
        .badge-admin { background: #fef2f2; color: #dc2626; }
        .badge-user  { background: #eff6ff; color: #1d4ed8; }

        /* Nút xác nhận */
        .btn-xn {
            padding: 5px 12px;
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-xn:hover { background: #dcfce7; }
        /* Form thêm/sửa sân */
.form-san {
    display: none;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 20px;
}
.form-san.show { display: block; }
.form-san h3   { font-size: 16px; font-weight: 700; margin-bottom: 18px; color: #15803d; }

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
.form-group { margin-bottom: 14px; }
.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 5px;
}
.form-group input,
.form-group select {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 14px;
    font-family: inherit;
    background: white;
}
.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #16a34a;
}
.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 6px;
}
.btn-luu {
    padding: 10px 24px;
    background: #16a34a;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
}
.btn-luu:hover { background: #15803d; }
.btn-huy-form {
    padding: 10px 20px;
    background: #f3f4f6;
    color: #374151;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
}
.btn-huy-form:hover { background: #e5e7eb; }

/* Nút sửa/xóa trong bảng */
.btn-sua {
    padding: 5px 12px;
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    margin-right: 4px;
}
.btn-sua:hover { background: #dbeafe; }
.btn-xoa {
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
.btn-xoa:hover { background: #fee2e2; }

/* Preview ảnh */
.anh-preview {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 8px;
    margin-top: 8px;
    display: none;
    border: 1px solid #e5e7eb;
}
/* Tab chat admin */
.chat-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 16px;
    height: 520px;
}

/* Danh sách user chat */
.chat-users {
    background: white;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    overflow-y: auto;
}

.chat-user-item {
    padding: 14px 16px;
    border-bottom: 1px solid #f3f4f6;
    cursor: pointer;
    transition: background .15s;
    text-decoration: none;
    display: block;
    color: inherit;
}
.chat-user-item:hover  { background: #f9fafb; }
.chat-user-item.active { background: #f0fdf4; border-left: 3px solid #16a34a; }

.chat-user-name  { font-weight: 700; font-size: 14px; color: #111827; margin-bottom: 3px; }
.chat-user-msg   { font-size: 12px; color: #6b7280; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.chat-user-time  { font-size: 11px; color: #9ca3af; margin-top: 2px; }

.chat-unread {
    float: right;
    background: #ef4444;
    color: white;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 99px;
}

/* Khung chat bên phải */
.chat-main {
    background: white;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.chat-main-header {
    padding: 14px 16px;
    border-bottom: 1px solid #f3f4f6;
    font-weight: 700;
    font-size: 15px;
    color: #111827;
    background: #f9fafb;
}

.chat-main-messages {
    flex: 1;
    overflow-y: auto;
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    background: #f9fafb;
}

.chat-main-msg {
    max-width: 75%;
    padding: 9px 13px;
    border-radius: 12px;
    font-size: 13px;
    line-height: 1.5;
}
.chat-main-msg.user {
    background: #e5e7eb;
    color: #374151;
    align-self: flex-start;
    border-bottom-left-radius: 4px;
}
.chat-main-msg.admin {
    background: #16a34a;
    color: white;
    align-self: flex-end;
    border-bottom-right-radius: 4px;
}
.chat-main-msg .tg {
    font-size: 10px;
    opacity: .6;
    margin-top: 4px;
}

.chat-main-input {
    padding: 12px 16px;
    border-top: 1px solid #e5e7eb;
    display: flex;
    gap: 8px;
    background: white;
}
.chat-main-input input {
    flex: 1;
    padding: 9px 14px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 14px;
    font-family: inherit;
}
.chat-main-input input:focus { outline: none; border-color: #16a34a; }
.chat-main-input button {
    padding: 9px 20px;
    background: #16a34a;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
}
.chat-main-input button:hover { background: #15803d; }

.chat-placeholder {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9ca3af;
    font-size: 14px;
    flex-direction: column;
    gap: 8px;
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
        <a href="admin.php">Quản trị</a>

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
                <div class="thong-bao-empty">Chưa có thông báo nào 📭</div>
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

        <a href="logout.php">Đăng xuất (<?= e($_SESSION['ho_ten']) ?>)</a>
    </div>
</nav>

<div class="container">

    <div class="page-title">
        <h1>⚙️ Trang quản trị</h1>
        <p>Tổng quan hệ thống SportBook</p>
    </div>
<?php if ($thongBao): ?>
    <div style="background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:14px;font-weight:600">
        ✅ <?= e($thongBao) ?>
    </div>
<?php endif; ?>

<?php if ($loiAdmin): ?>
    <div style="background:#fef2f2;color:#dc2626;border:1px solid #fecaca;padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:14px;font-weight:600">
        ❌ <?= e($loiAdmin) ?>
    </div>
<?php endif; ?>
    <!-- Thống kê -->
    <div class="stats">
        <div class="stat-card">
            <span class="icon">🏟️</span>
            <div class="label">Tổng số sân</div>
            <div class="value"><?= $tongSan ?></div>
        </div>
        <div class="stat-card">
            <span class="icon">👥</span>
            <div class="label">Người dùng</div>
            <div class="value"><?= $tongNguoi ?></div>
        </div>
        <div class="stat-card">
            <span class="icon">⏳</span>
            <div class="label">Chờ xác nhận</div>
            <div class="value"><?= $choXacNhan ?></div>
        </div>
        <div class="stat-card">
            <span class="icon">💰</span>
            <div class="label">Doanh thu</div>
            <div class="value" style="font-size:20px"><?= formatTien($doanhThu) ?></div>
        </div>
    </div>

<div class="tabs">
    <button class="tab <?= $tabActive === 'dat-san'     ? 'active' : '' ?>"
            onclick="doiTab(this, 'dat-san')">📋 Đặt sân gần đây</button>
    <button class="tab <?= $tabActive === 'nguoi-dung'  ? 'active' : '' ?>"
            onclick="doiTab(this, 'nguoi-dung')">👥 Người dùng</button>
    <button class="tab <?= $tabActive === 'quan-ly-san' ? 'active' : '' ?>"
            onclick="doiTab(this, 'quan-ly-san')">🏟️ Quản lý sân</button>
    <button class="tab <?= $tabActive === 'chat'        ? 'active' : '' ?>"
            onclick="doiTab(this, 'chat')">
        💬 Chat
        <?php if ($tinChuaDoc > 0): ?>
        <span style="background:#ef4444;color:white;font-size:11px;padding:2px 7px;border-radius:99px;margin-left:4px">
            <?= $tinChuaDoc ?>
        </span>
        <?php endif; ?>
    </button>
    <button class="tab <?= $tabActive === 'thong-ke'    ? 'active' : '' ?>"
            onclick="doiTab(this, 'thong-ke')">📊 Thống kê</button>
</div>

    <!-- Tab đặt sân -->
    <div id="tab-dat-san" class="tab-content <?= $tabActive === 'dat-san' ? 'active' : '' ?>">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Sân</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th>Giờ</th>
                        <th>Số giờ</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dsDatSan as $ds):
                        $badgeClass = match($ds['trang_thai']) {
                            'cho_xac_nhan' => 'badge-cho',
                            'da_xac_nhan'  => 'badge-xn',
                            'hoan_thanh'   => 'badge-ht',
                            'da_huy'       => 'badge-huy',
                            default        => ''
                        };
                        $badgeText = match($ds['trang_thai']) {
                            'cho_xac_nhan' => 'Chờ xác nhận',
                            'da_xac_nhan'  => 'Đã xác nhận',
                            'hoan_thanh'   => 'Hoàn thành',
                            'da_huy'       => 'Đã hủy',
                            default        => ''
                        };
                    ?>
                        <tr id="don-<?= $ds['id'] ?>">
                            <td style="color:#9ca3af">#<?= $ds['id'] ?></td>    
                        <td>
                            <strong><?= e($ds['ten_san']) ?></strong><br>
                            <small style="color:#9ca3af"><?= e($ds['ten_loai']) ?></small>
                        </td>
                        <td>
                            <?= e($ds['ho_ten']) ?><br>
                            <small style="color:#9ca3af"><?= e($ds['so_dien_thoai']) ?></small>
                        </td>
                        <td><?= formatNgay($ds['ngay_dat']) ?></td>
                        <td><?= substr($ds['gio_bat_dau'], 0, 5) ?></td>
                        <td><?= $ds['so_gio'] ?>h</td>
                        <td style="font-weight:700;color:#15803d"><?= formatTien($ds['tong_tien']) ?></td>
                        <td><span class="badge <?= $badgeClass ?>"><?= $badgeText ?></span></td>
                        <td>
                            <?php if ($ds['trang_thai'] === 'cho_xac_nhan'): ?>
                            <form method="POST" style="margin:0">
                                <input type="hidden" name="xac_nhan_id" value="<?= $ds['id'] ?>">
                                <button type="submit" class="btn-xn">✅ Xác nhận</button>
                            </form>
                            <?php else: ?>
                            <span style="color:#9ca3af;font-size:13px">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<!-- Tab quản lý sân -->
<div id="tab-quan-ly-san" class="tab-content <?= $tabActive === 'quan-ly-san' ? 'active' : '' ?>">

    <!-- Nút mở form thêm sân -->
    <div style="margin-bottom:16px">
        <button class="btn-luu" onclick="moFormThem()">+ Thêm sân mới</button>
    </div>

    <!-- Form thêm sân -->
    <div class="form-san" id="form-them">
        <h3>➕ Thêm sân mới</h3>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Tên sân</label>
                    <input type="text" name="ten_san" placeholder="VD: Sân Bóng Đá Trung Tâm" required>
                </div>
                <div class="form-group">
                    <label>Loại sân</label>
                    <select name="loai_san_id" required>
                        <option value="">-- Chọn loại --</option>
                        <?php foreach ($loaiSanList as $ls): ?>
                        <option value="<?= $ls['id'] ?>"><?= e($ls['ten_loai']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Địa chỉ</label>
                <input type="text" name="dia_chi" placeholder="VD: Phường Phú Hội, TP.Huế" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Giá/giờ (VNĐ)</label>
                    <input type="number" name="gia_gio" placeholder="VD: 150000" min="10000" required>
                </div>
                <div class="form-group">
                    <label>Link ảnh</label>
                    <input type="text" name="anh" placeholder="https://..." id="anh-them"
                           oninput="xemAnh(this, 'preview-them')">
                    <img id="preview-them" class="anh-preview" src="" alt="Preview">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" name="them_san" class="btn-luu">💾 Lưu sân</button>
                <button type="button" class="btn-huy-form" onclick="dongForm('form-them')">Hủy</button>
            </div>
        </form>
    </div>

    <!-- Form sửa sân -->
    <div class="form-san" id="form-sua">
        <h3>✏️ Sửa thông tin sân</h3>
        <form method="POST">
            <input type="hidden" name="san_id" id="sua-san-id">
            <div class="form-row">
                <div class="form-group">
                    <label>Tên sân</label>
                    <input type="text" name="ten_san" id="sua-ten-san" required>
                </div>
                <div class="form-group">
                    <label>Loại sân</label>
                    <select name="loai_san_id" id="sua-loai-san" required>
                        <?php foreach ($loaiSanList as $ls): ?>
                        <option value="<?= $ls['id'] ?>"><?= e($ls['ten_loai']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Địa chỉ</label>
                <input type="text" name="dia_chi" id="sua-dia-chi" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Giá/giờ (VNĐ)</label>
                    <input type="number" name="gia_gio" id="sua-gia-gio" min="10000" required>
                </div>
                <div class="form-group">
                    <label>Link ảnh</label>
                    <input type="text" name="anh" id="sua-anh"
                           oninput="xemAnh(this, 'preview-sua')">
                    <img id="preview-sua" class="anh-preview" src="" alt="Preview">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" name="sua_san" class="btn-luu">💾 Cập nhật</button>
                <button type="button" class="btn-huy-form" onclick="dongForm('form-sua')">Hủy</button>
            </div>
        </form>
    </div>

    <!-- Bảng danh sách sân -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ảnh</th>
                    <th>Tên sân</th>
                    <th>Địa chỉ</th>
                    <th>Loại</th>
                    <th>Giá/giờ</th>
                    <th>Đánh giá</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dsSanAdmin as $san): ?>
                <tr>
                    <td style="color:#9ca3af">#<?= $san['id'] ?></td>
                    <td>
                        <img src="<?= e($san['anh']) ?>" alt=""
                             style="width:52px;height:40px;object-fit:cover;border-radius:6px">
                    </td>
                    <td><strong><?= e($san['ten_san']) ?></strong></td>
                    <td style="font-size:13px;color:#6b7280"><?= e($san['dia_chi']) ?></td>
                    <td><?= e($san['ten_loai']) ?></td>
                    <td style="font-weight:700;color:#15803d">
                        <?= number_format($san['gia_gio'], 0, ',', '.') ?>đ
                    </td>
                    <td>⭐ <?= $san['danh_gia'] ?></td>
                    <td>
                        <!-- Nút sửa -->
                        <button class="btn-sua" onclick="moFormSua(
                            <?= $san['id'] ?>,
                            '<?= addslashes($san['ten_san']) ?>',
                            '<?= addslashes($san['dia_chi']) ?>',
                            <?= $san['gia_gio'] ?>,
                            '<?= addslashes($san['anh']) ?>',
                            <?= $san['loai_san_id'] ?>
                        )">✏️ Sửa</button>

                        <!-- Nút xóa -->
                        <form method="POST" style="display:inline"
                              onsubmit="return confirm('Xóa sân <?= addslashes($san['ten_san']) ?>?')">
                            <input type="hidden" name="san_id" value="<?= $san['id'] ?>">
                            <button type="submit" name="xoa_san" class="btn-xoa">🗑️ Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Tab thống kê -->
<div id="tab-thong-ke" class="tab-content <?= $tabActive === 'thong-ke' ? 'active' : '' ?>">

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">

        <!-- Biểu đồ doanh thu 7 ngày -->
        <div style="background:white;border-radius:12px;padding:24px;box-shadow:0 1px 4px rgba(0,0,0,.07);border:1px solid #e5e7eb">
            <h3 style="font-size:15px;font-weight:700;color:#111827;margin-bottom:16px">
                💰 Doanh thu 7 ngày gần nhất
            </h3>
            <canvas id="chartDoanhThu" height="200"></canvas>
        </div>

        <!-- Biểu đồ tỉ lệ môn -->
        <div style="background:white;border-radius:12px;padding:24px;box-shadow:0 1px 4px rgba(0,0,0,.07);border:1px solid #e5e7eb">
            <h3 style="font-size:15px;font-weight:700;color:#111827;margin-bottom:16px">
                🏅 Tỉ lệ đặt sân theo môn
            </h3>
            <canvas id="chartTiLe" height="200"></canvas>
        </div>

    </div>

    <!-- Biểu đồ top sân -->
    <div style="background:white;border-radius:12px;padding:24px;box-shadow:0 1px 4px rgba(0,0,0,.07);border:1px solid #e5e7eb">
        <h3 style="font-size:15px;font-weight:700;color:#111827;margin-bottom:16px">
            🏆 Top 5 sân được đặt nhiều nhất
        </h3>
        <canvas id="chartTopSan" height="120"></canvas>
    </div>

</div>
<!-- Tab chat -->
<div id="tab-chat" class="tab-content <?= $tabActive === 'chat' ? 'active' : '' ?>">
    <div class="chat-layout">

        <!-- Danh sách user -->
        <div class="chat-users">
            <?php if (empty($dsChat)): ?>
            <div style="padding:20px;text-align:center;color:#9ca3af;font-size:13px">
                Chưa có tin nhắn nào
            </div>
            <?php else: ?>
                <?php foreach ($dsChat as $cu): ?>
                <a href="admin.php?tab=chat&user=<?= $cu['id'] ?>"
                   class="chat-user-item <?= $userChatId == $cu['id'] ? 'active' : '' ?>">
                    <?php if ($cu['chua_doc'] > 0): ?>
                    <span class="chat-unread"><?= $cu['chua_doc'] ?></span>
                    <?php endif; ?>
                    <div class="chat-user-name">
                        <?= e($cu['ho_ten']) ?>
                    </div>
                    <div class="chat-user-msg">
                        <?= $cu['nguoi_gui'] === 'admin' ? 'Bạn: ' : '' ?>
                        <?= e($cu['tin_moi_nhat']) ?>
                    </div>
                    <div class="chat-user-time">
                        <?= date('H:i d/m', strtotime($cu['thoi_gian'])) ?>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Khung chat chính -->
        <div class="chat-main">
            <?php if (!$userChatId): ?>
            <div class="chat-placeholder">
                <span style="font-size:40px">💬</span>
                <span>Chọn một cuộc hội thoại để bắt đầu</span>
            </div>

            <?php else: ?>
            <?php
            // Lấy tên user đang chat
            $stmtU = $pdo->prepare("SELECT ho_ten FROM users WHERE id = ?");
            $stmtU->execute([$userChatId]);
            $tenUser = $stmtU->fetch()['ho_ten'] ?? 'Người dùng';
            ?>
            <div class="chat-main-header">
                💬 Chat với <?= e($tenUser) ?>
            </div>

            <div class="chat-main-messages" id="admin-chat-messages">
                <?php if (empty($lichSuChatAdmin)): ?>
                <div style="text-align:center;color:#9ca3af;font-size:13px;padding:20px">
                    Chưa có tin nhắn
                </div>
                <?php else: ?>
                    <?php foreach ($lichSuChatAdmin as $tin): ?>
                    <div class="chat-main-msg <?= $tin['nguoi_gui'] ?>">
                        <?= e($tin['noi_dung']) ?>
                        <div class="tg">
                            <?= date('H:i d/m', strtotime($tin['ngay_tao'])) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <form method="POST" class="chat-main-input">
                <input type="hidden" name="chat_user_id" value="<?= $userChatId ?>">
                <input type="text" name="noi_dung_reply"
                       placeholder="Nhập tin nhắn trả lời..."
                       autocomplete="off" required>
                <button type="submit" name="reply_chat">Gửi</button>
            </form>
            <?php endif; ?>
        </div>

    </div>
</div>
    <!-- Tab người dùng -->
    <div id="tab-nguoi-dung" class="tab-content">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Vai trò</th>
                        <th>Ngày tạo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nguoiDung as $u): ?>
                    <tr>
                        <td style="color:#9ca3af">#<?= $u['id'] ?></td>
                        <td><strong><?= e($u['ho_ten']) ?></strong></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e($u['so_dien_thoai']) ?></td>
                        <td>
                            <span class="badge <?= $u['vai_tro'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                                <?= $u['vai_tro'] === 'admin' ? '👑 Admin' : '👤 User' ?>
                            </span>
                        </td>
                        <td style="font-size:13px;color:#6b7280">
                            <?= date('d/m/Y', strtotime($u['ngay_tao'])) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
// ====== Dữ liệu biểu đồ từ PHP ======
const nhan   = <?= $chartNhan ?>;
const tien   = <?= $chartTien ?>;
const topTen = <?= $chartTopTen ?>;
const topSo  = <?= $chartTopSo ?>;
const tiTen  = <?= $chartTiTen ?>;
const tiSo   = <?= $chartTiSo ?>;

const mauSac = ['#16a34a','#3b82f6','#f97316','#8b5cf6','#ec4899','#14b8a6'];

// Biểu đồ doanh thu 7 ngày
new Chart(document.getElementById('chartDoanhThu'), {
    type: 'line',
    data: {
        labels: nhan,
        datasets: [{
            label: 'Doanh thu (đ)',
            data: tien,
            borderColor: '#16a34a',
            backgroundColor: 'rgba(22,163,74,.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#16a34a',
            pointRadius: 4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => new Intl.NumberFormat('vi-VN').format(ctx.raw) + 'đ'
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: val => new Intl.NumberFormat('vi-VN').format(val) + 'đ'
                }
            }
        }
    }
});

// Biểu đồ tỉ lệ môn
new Chart(document.getElementById('chartTiLe'), {
    type: 'doughnut',
    data: {
        labels: tiTen,
        datasets: [{
            data: tiSo,
            backgroundColor: mauSac,
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 13 } } }
        }
    }
});

// Biểu đồ top sân
new Chart(document.getElementById('chartTopSan'), {
    type: 'bar',
    data: {
        labels: topTen,
        datasets: [{
            label: 'Số lượt đặt',
            data: topSo,
            backgroundColor: mauSac,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true } }
    }
});

// ====== Quản lý tab ======
function doiTab(el, ten) {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('tab-' + ten).classList.add('active');
}

function moFormThem() {
    dongForm('form-sua');
    document.getElementById('form-them').classList.toggle('show');
}

function moFormSua(id, ten, diaChi, gia, anh, loaiId) {
    dongForm('form-them');
    document.getElementById('sua-san-id').value   = id;
    document.getElementById('sua-ten-san').value  = ten;
    document.getElementById('sua-dia-chi').value  = diaChi;
    document.getElementById('sua-gia-gio').value  = gia;
    document.getElementById('sua-anh').value      = anh;
    document.getElementById('sua-loai-san').value = loaiId;

    const preview = document.getElementById('preview-sua');
    if (anh) {
        preview.src = anh;
        preview.style.display = 'block';
    }
    document.getElementById('form-sua').classList.add('show');
    document.getElementById('form-sua').scrollIntoView({ behavior: 'smooth' });
}

function dongForm(id) {
    document.getElementById(id).classList.remove('show');
}

function xemAnh(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.value) {
        preview.src = input.value;
        preview.style.display = 'block';
        preview.onerror = () => preview.style.display = 'none';
    } else {
        preview.style.display = 'none';
    }
}

// Giữ tab active sau reload
const tabParam = new URLSearchParams(window.location.search).get('tab');
if (tabParam) {
    const tabBtn = document.querySelector(`.tab[onclick*="${tabParam}"]`);
    if (tabBtn) {
        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
        tabBtn.classList.add('active');
        document.getElementById('tab-' + tabParam).classList.add('active');
    }
}

// Cuộn xuống tin nhắn mới nhất khi mở chat
const adminMsgs = document.getElementById('admin-chat-messages');
if (adminMsgs) {
    adminMsgs.scrollTop = adminMsgs.scrollHeight;
}
// Mở đóng chuông thông báo khi click
const tbBtn = document.querySelector('.thong-bao-btn');
const tbDropdown = document.querySelector('.thong-bao-dropdown');

if (tbBtn && tbDropdown) {
    tbBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        tbDropdown.classList.toggle('show');
    });

    tbDropdown.addEventListener('click', function(e) {
        e.stopPropagation();
    });

    document.addEventListener('click', function() {
        tbDropdown.classList.remove('show');
    });
}
</script>
</body>
</html>
