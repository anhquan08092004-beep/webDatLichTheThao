<?php
require_once 'includes/functions.php';
// Xử lý đọc thông báo
if (daDangNhap()) {
    if (isset($_GET['doc_het'])) {
        danhDauDaDoc($_SESSION['user_id']);
        header('Location: index.php');
        exit;
    }
    if (isset($_GET['doc_tb'])) {
        danhDauMotDaDoc((int)$_GET['doc_tb'], $_SESSION['user_id']);
        header('Location: index.php');
        exit;
    }
}
// Xử lý chat
if (daDangNhap() && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gui_chat'])) {
    $noiDung = trim($_POST['noi_dung'] ?? '');
    if (!empty($noiDung)) {
        guiTinNhan($_SESSION['user_id'], 'user', $noiDung);
        // Thông báo cho admin
        $admins = $pdo->query("SELECT id FROM users WHERE vai_tro = 'admin'")->fetchAll();
        foreach ($admins as $admin) {
            taoThongBao(
                $admin['id'],
                '💬 Tin nhắn mới từ ' . $_SESSION['ho_ten'],
                $noiDung
            );
        }
    }
    header('Location: index.php');
    exit;
}
// Lọc theo loại sân nếu người dùng có chọn
$loaiId = isset($_GET['loai']) ? (int)$_GET['loai'] : null;

$loaiSan = layLoaiSan();
$dsSan   = layDanhSachSan($loaiId);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportBook - Đặt Sân Thể Thao</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: sans-serif; background: #f3f4f6; color: #374151; }

        /* Navbar */
        .navbar {
            background: #16a34a;
            padding: 14px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar .logo { color: white; font-size: 22px; font-weight: bold; text-decoration: none; }
        .navbar .nav-links a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-size: 15px;
        }
        .navbar .nav-links a:hover { text-decoration: underline; }

        /* Layout */
        .container { max-width: 1100px; margin: 0 auto; padding: 32px 16px; }

        /* Thẻ loại sân */
        .loai-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 36px;
        }
        .loai-card {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            text-decoration: none;
            color: #374151;
            transition: border-color .2s;
        }
        .loai-card:hover, .loai-card.active { border-color: #16a34a; background: #f0fdf4; }
        .loai-card h3 { font-size: 16px; margin-bottom: 4px; }
        .loai-card p  { font-size: 13px; color: #9ca3af; }

        /* Thẻ sân */
        .san-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .san-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }
        .san-card img { width: 100%; height: 180px; object-fit: cover; }
        .san-card .body { padding: 16px; }
        .san-card h3 { font-size: 16px; margin-bottom: 6px; }
        .san-card .dia-chi { font-size: 13px; color: #6b7280; margin-bottom: 12px; }
        .san-card .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #f3f4f6;
            padding-top: 12px;
        }
        .san-card .gia { font-size: 18px; font-weight: bold; color: #15803d; }
        .san-card .gia span { font-size: 12px; font-weight: normal; color: #9ca3af; }
        .btn-dat {
            background: #16a34a;
            color: white;
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        .btn-dat:hover { background: #15803d; }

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
/* Widget chat nổi */
.chat-widget {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 9999;
}

.chat-toggle {
    width: 56px;
    height: 56px;
    background: #16a34a;
    border-radius: 50%;
    border: none;
    cursor: pointer;
    font-size: 24px;
    box-shadow: 0 4px 16px rgba(22,163,74,.4);
    transition: all .2s;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}
.chat-toggle:hover { transform: scale(1.1); background: #15803d; }

/* Số tin chưa đọc */
.chat-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    background: #ef4444;
    color: white;
    font-size: 10px;
    font-weight: 700;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid white;
}

/* Khung chat */
.chat-box {
    display: none;
    position: absolute;
    bottom: 68px;
    right: 0;
    width: 320px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0,0,0,.15);
    overflow: hidden;
    border: 1px solid #e5e7eb;
}
.chat-box.show { display: flex; flex-direction: column; }

.chat-header {
    background: #16a34a;
    padding: 14px 16px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.chat-header h4 { font-size: 14px; font-weight: 700; }
.chat-header p  { font-size: 11px; opacity: .8; }
.chat-close {
    background: none;
    border: none;
    color: white;
    font-size: 18px;
    cursor: pointer;
    padding: 0 4px;
}

/* Tin nhắn */
.chat-messages {
    height: 280px;
    overflow-y: auto;
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    background: #f9fafb;
}

.chat-msg {
    max-width: 80%;
    padding: 8px 12px;
    border-radius: 12px;
    font-size: 13px;
    line-height: 1.5;
}
.chat-msg.user {
    background: #16a34a;
    color: white;
    align-self: flex-end;
    border-bottom-right-radius: 4px;
}
.chat-msg.admin {
    background: white;
    color: #374151;
    align-self: flex-start;
    border-bottom-left-radius: 4px;
    border: 1px solid #e5e7eb;
}
.chat-msg .tg {
    font-size: 10px;
    opacity: .6;
    margin-top: 4px;
    text-align: right;
}

.chat-empty {
    text-align: center;
    color: #9ca3af;
    font-size: 13px;
    padding: 20px;
}

/* Input nhắn tin */
.chat-input {
    padding: 12px;
    border-top: 1px solid #e5e7eb;
    display: flex;
    gap: 8px;
    background: white;
}
.chat-input input {
    flex: 1;
    padding: 8px 12px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 13px;
    font-family: inherit;
    outline: none;
}
.chat-input input:focus { border-color: #16a34a; }
.chat-input button {
    padding: 8px 14px;
    background: #16a34a;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-family: inherit;
    font-weight: 600;
}
.chat-input button:hover { background: #15803d; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <a href="index.php" class="logo">⚽ SportBook</a>
    <div class="nav-links">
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

    <!-- Chọn loại sân -->
    <h2 style="margin-bottom:16px">Chọn môn thể thao</h2>
    <div class="loai-grid">
        <?php foreach ($loaiSan as $loai): ?>
        <a href="index.php?loai=<?= $loai['id'] ?>"
           class="loai-card <?= $loaiId == $loai['id'] ? 'active' : '' ?>">
            <h3><?= e($loai['ten_loai']) ?></h3>
            <p><?= e($loai['mo_ta']) ?></p>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- Danh sách sân -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px">
        <h2>
            <?= $loaiId ? 'Sân đang lọc' : 'Tất cả sân' ?>
            <span style="font-size:15px;font-weight:normal;color:#9ca3af">
                (<?= count($dsSan) ?> sân)
            </span>
        </h2>
        <?php if ($loaiId): ?>
            <a href="index.php" style="color:#16a34a;font-size:14px">✕ Bỏ lọc</a>
        <?php endif; ?>
    </div>

  <div class="san-grid">
    <?php foreach ($dsSan as $san): ?>
    <div class="san-card">
    <!-- Bấm ảnh → vào chi tiết sân -->
    <a href="chi-tiet-san.php?san_id=<?= $san['id'] ?>">
        <img src="<?= e($san['anh']) ?>" alt="<?= e($san['ten_san']) ?>">
    </a>
    <div class="body">
        <!-- Bấm tên → vào chi tiết sân -->
        <a href="chi-tiet-san.php?san_id=<?= $san['id'] ?>"
           style="text-decoration:none;color:inherit">
            <h3><?= e($san['ten_san']) ?></h3>
        </a>
        <p class="dia-chi">📍 <?= e($san['dia_chi']) ?> &nbsp;·&nbsp; ⭐ <?= $san['danh_gia'] ?></p>
        <div class="footer">
            <div class="gia">
                <?= number_format($san['gia_gio'], 0, ',', '.') ?>đ
                <span>/giờ</span>
            </div>
            <!-- Nút này → vào đặt sân -->
            <a href="dat-san.php?san_id=<?= $san['id'] ?>" class="btn-dat">Đặt ngay</a>
        </div>
    </div>
</div>
    <?php endforeach; ?>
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
<?php if (daDangNhap()): ?>
<?php
$lichSuChat = layLichSuChat($_SESSION['user_id']);
$soChatChuaDoc = 0;
foreach ($lichSuChat as $tin) {
    if ($tin['nguoi_gui'] === 'admin' && !$tin['da_doc']) $soChatChuaDoc++;
}
?>
<div class="chat-widget">
    <!-- Nút mở chat -->
    <button class="chat-toggle" onclick="toggleChat()" id="chat-toggle-btn">
        💬
        <?php if ($soChatChuaDoc > 0): ?>
        <span class="chat-badge"><?= $soChatChuaDoc ?></span>
        <?php endif; ?>
    </button>

    <!-- Khung chat -->
    <div class="chat-box" id="chat-box">
        <div class="chat-header">
            <div>
                <h4>💬 Chat hỗ trợ</h4>
                <p>Chúng tôi thường trả lời trong vài phút</p>
            </div>
            <button class="chat-close" onclick="toggleChat()">✕</button>
        </div>

        <!-- Tin nhắn -->
        <div class="chat-messages" id="chat-messages">
            <?php if (empty($lichSuChat)): ?>
            <div class="chat-empty">
                👋 Xin chào! Bạn cần hỗ trợ gì không?
            </div>
            <?php else: ?>
                <?php foreach ($lichSuChat as $tin): ?>
                <div class="chat-msg <?= $tin['nguoi_gui'] ?>">
                    <?= e($tin['noi_dung']) ?>
                    <div class="tg">
                        <?= date('H:i d/m', strtotime($tin['ngay_tao'])) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Input nhắn tin -->
        <form method="POST" class="chat-input" id="chat-form">
            <input type="text" name="noi_dung" id="chat-input"
                   placeholder="Nhắn tin..." autocomplete="off" required>
            <button type="submit" name="gui_chat">Gửi</button>
        </form>
    </div>
</div>

<script>
function toggleChat() {
    const box = document.getElementById('chat-box');
    box.classList.toggle('show');

    // Cuộn xuống tin nhắn mới nhất
    if (box.classList.contains('show')) {
        const msgs = document.getElementById('chat-messages');
        msgs.scrollTop = msgs.scrollHeight;
    }
}

// Gửi chat không reload trang
document.getElementById('chat-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const input  = document.getElementById('chat-input');
    const noiDung = input.value.trim();
    if (!noiDung) return;

    // Hiển thị tin nhắn ngay lập tức
    const msgs = document.getElementById('chat-messages');
    const div  = document.createElement('div');
    div.className = 'chat-msg user';
    div.innerHTML = noiDung + '<div class="tg">Vừa xong</div>';
    msgs.appendChild(div);
    msgs.scrollTop = msgs.scrollHeight;
    input.value = '';

    // Gửi lên server bằng AJAX
    fetch('chat-handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'noi_dung=' + encodeURIComponent(noiDung)
    });
});
</script>
<?php endif; ?>
</body>
</html>