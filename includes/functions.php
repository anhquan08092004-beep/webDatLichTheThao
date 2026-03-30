<?php
require_once __DIR__ . '/config.php';

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}


function formatTien($so) {
    return number_format($so, 0, ',', '.') . 'đ';
}


function formatNgay($ngay) {
    $thu = ['CN','T2','T3','T4','T5','T6','T7'];
    $ts  = strtotime($ngay);
    return $thu[date('w', $ts)] . ', ' . date('d/m/Y', $ts);
}




function daDangNhap() {
    return isset($_SESSION['user_id']);
}


function laAdmin() {
    return isset($_SESSION['vai_tro']) && $_SESSION['vai_tro'] === 'admin';
}


function yeuCauDangNhap() {
    if (!daDangNhap()) {
        header('Location: login.php');
        exit;
    }
}


function dangNhap($email, $matKhau) {
    global $pdo;

    $email = trim(strtolower($email));

    $stmt = $pdo->prepare("SELECT * FROM users WHERE LOWER(email) = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        return false; 
    }

    if (!password_verify($matKhau, $user['mat_khau'])) {
        return false; 
    }

    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['ho_ten']  = $user['ho_ten'];
    $_SESSION['email']   = $user['email'];
    $_SESSION['vai_tro'] = $user['vai_tro'];
    return true;
}


function dangKy($hoTen, $email, $sdt, $matKhau) {
    global $pdo;

    
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetch()) {
        return ['ok' => false, 'msg' => 'Email này đã được đăng ký rồi!'];
    }

    $hash = password_hash($matKhau, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (ho_ten, email, so_dien_thoai, mat_khau) VALUES (?,?,?,?)");
    $stmt->execute([$hoTen, $email, $sdt, $hash]);

    return ['ok' => true, 'msg' => 'Đăng ký thành công!'];
}



function layLoaiSan() {
    global $pdo;
    return $pdo->query("SELECT * FROM loai_san")->fetchAll();
}


function layDanhSachSan($loaiId = null) {
    global $pdo;
    if ($loaiId) {
        $stmt = $pdo->prepare("SELECT s.*, l.ten_loai FROM san s JOIN loai_san l ON s.loai_san_id = l.id WHERE s.loai_san_id = ? ORDER BY s.danh_gia DESC");
        $stmt->execute([$loaiId]);
    } else {
        $stmt = $pdo->query("SELECT s.*, l.ten_loai FROM san s JOIN loai_san l ON s.loai_san_id = l.id ORDER BY s.danh_gia DESC");
    }
    return $stmt->fetchAll();
}


function laySanTheoId($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT s.*, l.ten_loai FROM san s JOIN loai_san l ON s.loai_san_id = l.id WHERE s.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}




function datSan($userId, $sanId, $ngay, $gio, $soGio) {
    global $pdo;

    $san      = laySanTheoId($sanId);
    $tongTien = $san['gia_gio'] * $soGio;

    $stmt = $pdo->prepare("INSERT INTO dat_san (user_id, san_id, ngay_dat, gio_bat_dau, so_gio, tong_tien) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$userId, $sanId, $ngay, $gio . ':00', $soGio, $tongTien]);

    $datSanId = $pdo->lastInsertId();

    // Lấy thông tin người đặt
    $stmtUser = $pdo->prepare("SELECT ho_ten, so_dien_thoai FROM users WHERE id = ?");
    $stmtUser->execute([$userId]);
    $user = $stmtUser->fetch();

    // Lấy tất cả admin để gửi thông báo
    $admins = $pdo->query("SELECT id FROM users WHERE vai_tro = 'admin'")->fetchAll();

    foreach ($admins as $admin) {
        taoThongBao(
            $admin['id'],
            '🏟️ Có đơn đặt sân mới!',
            $user['ho_ten'] . ' vừa đặt sân ' . $san['ten_san'] .
            ' vào ngày ' . date('d/m/Y', strtotime($ngay)) .
            ' lúc ' . $gio .
            ' — SĐT: ' . $user['so_dien_thoai'],
            $datSanId
        );
    }

    return ['ok' => true, 'msg' => 'Đặt sân thành công!'];
}


function layLichSu($userId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT d.*, s.ten_san, s.dia_chi, l.ten_loai
        FROM dat_san d
        JOIN san s ON d.san_id = s.id
        JOIN loai_san l ON s.loai_san_id = l.id
        WHERE d.user_id = ?
        ORDER BY d.ngay_tao DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function huyDatSan($datSanId, $userId) {
    global $pdo;

    // Lấy thông tin trước khi hủy
    $stmt = $pdo->prepare("
        SELECT d.*, s.ten_san
        FROM dat_san d
        JOIN san s ON d.san_id = s.id
        WHERE d.id = ? AND d.user_id = ?
    ");
    $stmt->execute([$datSanId, $userId]);
    $datSan = $stmt->fetch();

    $stmt = $pdo->prepare("
        UPDATE dat_san SET trang_thai = 'da_huy' 
        WHERE id = ? AND user_id = ? AND trang_thai = 'cho_xac_nhan'
    ");
    $stmt->execute([$datSanId, $userId]);

    if ($stmt->rowCount() > 0 && $datSan) {
        taoThongBao(
            $userId,
            '❌ Đã hủy đặt sân',
            'Bạn đã hủy lịch đặt sân ' . $datSan['ten_san'] . ' vào ngày ' .
            formatNgay($datSan['ngay_dat']) . '.',
            $datSanId
        );
        return true;
    }
    return false;
}

// Hàm query nhanh dùng cho admin
function getDB_query($sql) {
    global $pdo;
    return $pdo->query($sql);
}

// Lấy tất cả đặt sân (dùng cho admin)
function layTatCaDatSan() {
    global $pdo;
    return $pdo->query("
        SELECT d.*, s.ten_san, u.ho_ten, u.so_dien_thoai, l.ten_loai
        FROM dat_san d
        JOIN san s ON d.san_id = s.id
        JOIN users u ON d.user_id = u.id
        JOIN loai_san l ON s.loai_san_id = l.id
        ORDER BY d.ngay_tao DESC
        LIMIT 30
    ")->fetchAll();
}
function layTatCaNguoiDung() {
    global $pdo;
    return $pdo->query("
        SELECT id, ho_ten, email, so_dien_thoai, vai_tro, ngay_tao
        FROM users
        ORDER BY ngay_tao DESC
    ")->fetchAll();
}
// Lấy danh sách giờ đã bị đặt của 1 sân trong 1 ngày
function layGioDaDat($sanId, $ngay) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT gio_bat_dau 
        FROM dat_san 
        WHERE san_id = ? 
        AND ngay_dat = ? 
        AND trang_thai != 'da_huy'
    ");
    $stmt->execute([$sanId, $ngay]);
    $rows = $stmt->fetchAll();

    // Trả về mảng giờ đã đặt, ví dụ: ['08:00', '09:00', '14:00']
    return array_column($rows, 'gio_bat_dau');
}
// Thêm sân mới
function themSan($tenSan, $diaChi, $giaGio, $anh, $loaiSanId) {
    global $pdo;
    $stmt = $pdo->prepare("
        INSERT INTO san (ten_san, dia_chi, gia_gio, anh, loai_san_id, danh_gia, so_luong_danh_gia)
        VALUES (?, ?, ?, ?, ?, 5.0, 0)
    ");
    $stmt->execute([$tenSan, $diaChi, $giaGio, $anh, $loaiSanId]);
    return true;
}

// Sửa thông tin sân
function suaSan($id, $tenSan, $diaChi, $giaGio, $anh, $loaiSanId) {
    global $pdo;
    $stmt = $pdo->prepare("
        UPDATE san 
        SET ten_san = ?, dia_chi = ?, gia_gio = ?, anh = ?, loai_san_id = ?
        WHERE id = ?
    ");
    $stmt->execute([$tenSan, $diaChi, $giaGio, $anh, $loaiSanId, $id]);
    return true;
}

// Xóa sân
function xoaSan($id) {
    global $pdo;
    // Kiểm tra sân có lịch đặt chưa hoàn thành không
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as tong FROM dat_san 
        WHERE san_id = ? AND trang_thai IN ('cho_xac_nhan', 'da_xac_nhan')
    ");
    $stmt->execute([$id]);
    $tong = $stmt->fetch()['tong'];

    if ($tong > 0) {
        return ['ok' => false, 'msg' => 'Không thể xóa! Sân này đang có ' . $tong . ' lịch đặt chưa hoàn thành.'];
    }

    $pdo->prepare("DELETE FROM san WHERE id = ?")->execute([$id]);
    return ['ok' => true, 'msg' => 'Đã xóa sân thành công!'];
}
// Lấy thông tin chi tiết 1 người dùng
function layThongTinUser($userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

// Cập nhật thông tin cá nhân
function capNhatProfile($userId, $hoTen, $sdt) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE users SET ho_ten = ?, so_dien_thoai = ? WHERE id = ?");
    $stmt->execute([$hoTen, $sdt, $userId]);
    // Cập nhật luôn session
    $_SESSION['ho_ten'] = $hoTen;
    return true;
}

// Đổi mật khẩu
function doiMatKhau($userId, $matKhauCu, $matKhauMoi) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT mat_khau FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!password_verify($matKhauCu, $user['mat_khau'])) {
        return ['ok' => false, 'msg' => 'Mật khẩu cũ không đúng!'];
    }

    $hash = password_hash($matKhauMoi, PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE users SET mat_khau = ? WHERE id = ?")
        ->execute([$hash, $userId]);
    return ['ok' => true, 'msg' => 'Đổi mật khẩu thành công!'];
}

// Thống kê cá nhân
function thongKeCaNhan($userId) {
    global $pdo;

    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as tong_dat,
            SUM(CASE WHEN trang_thai != 'da_huy' THEN tong_tien ELSE 0 END) as tong_tien,
            SUM(CASE WHEN trang_thai = 'hoan_thanh' THEN 1 ELSE 0 END) as da_choi,
            SUM(CASE WHEN trang_thai = 'da_huy' THEN 1 ELSE 0 END) as da_huy
        FROM dat_san WHERE user_id = ?
    ");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}
// Kiểm tra lần đặt sân này đã đánh giá chưa
function daDanhGia($datSanId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id FROM danh_gia WHERE dat_san_id = ?");
    $stmt->execute([$datSanId]);
    return $stmt->fetch() ? true : false;
}

// Gửi đánh giá
function guiDanhGia($userId, $sanId, $datSanId, $soSao, $nhanXet) {
    global $pdo;

    // Kiểm tra lần đặt này có phải của user không
    $stmt = $pdo->prepare("
        SELECT id FROM dat_san 
        WHERE id = ? AND user_id = ? AND trang_thai = 'hoan_thanh'
    ");
    $stmt->execute([$datSanId, $userId]);
    if (!$stmt->fetch()) {
        return ['ok' => false, 'msg' => 'Không thể đánh giá lần đặt sân này!'];
    }

    // Kiểm tra đã đánh giá chưa
    if (daDanhGia($datSanId)) {
        return ['ok' => false, 'msg' => 'Bạn đã đánh giá lần đặt sân này rồi!'];
    }

    // Lưu đánh giá
    $stmt = $pdo->prepare("
        INSERT INTO danh_gia (user_id, san_id, dat_san_id, so_sao, nhan_xet)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$userId, $sanId, $datSanId, $soSao, $nhanXet]);

    // Cập nhật điểm đánh giá trung bình của sân
    $stmt = $pdo->prepare("
        UPDATE san SET 
            danh_gia = (
                SELECT ROUND(AVG(so_sao), 1) 
                FROM danh_gia 
                WHERE san_id = ?
            ),
            so_luong_danh_gia = (
                SELECT COUNT(*) 
                FROM danh_gia 
                WHERE san_id = ?
            )
        WHERE id = ?
    ");
    $stmt->execute([$sanId, $sanId, $sanId]);

    return ['ok' => true, 'msg' => 'Cảm ơn bạn đã đánh giá!'];
}

// Lấy danh sách đánh giá của 1 sân
function layDanhGiaSan($sanId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT dg.*, u.ho_ten
        FROM danh_gia dg
        JOIN users u ON dg.user_id = u.id
        WHERE dg.san_id = ?
        ORDER BY dg.ngay_tao DESC
        LIMIT 10
    ");
    $stmt->execute([$sanId]);
    return $stmt->fetchAll();
}
// Tự động chuyển sang hoàn thành nếu đã qua ngày chơi
function tuDongHoanThanh() {
    global $pdo;
    $pdo->query("
        UPDATE dat_san 
        SET trang_thai = 'hoan_thanh'
        WHERE trang_thai = 'da_xac_nhan'
        AND ngay_dat < CURDATE()
    ");
}
// Doanh thu 7 ngày gần nhất
function doanhThu7Ngay() {
    global $pdo;
    $results = [];

    for ($i = 6; $i >= 0; $i--) {
        $ngay  = date('Y-m-d', strtotime("-$i days"));
        $nhan  = date('d/m', strtotime("-$i days"));

        $stmt  = $pdo->prepare("
            SELECT COALESCE(SUM(tong_tien), 0) as tong
            FROM dat_san
            WHERE ngay_dat = ? AND trang_thai != 'da_huy'
        ");
        $stmt->execute([$ngay]);
        $tong = $stmt->fetch()['tong'];

        $results[] = [
            'ngay'  => $nhan,
            'tong'  => (int)$tong
        ];
    }
    return $results;
}

// Top 5 sân được đặt nhiều nhất
function topSanDatNhieu() {
    global $pdo;
    return $pdo->query("
        SELECT s.ten_san, COUNT(d.id) as so_luot
        FROM dat_san d
        JOIN san s ON d.san_id = s.id
        WHERE d.trang_thai != 'da_huy'
        GROUP BY d.san_id
        ORDER BY so_luot DESC
        LIMIT 5
    ")->fetchAll();
}

// Tỉ lệ đặt sân theo môn thể thao
function tiLeMon() {
    global $pdo;
    return $pdo->query("
        SELECT l.ten_loai, COUNT(d.id) as so_luot
        FROM dat_san d
        JOIN san s ON d.san_id = s.id
        JOIN loai_san l ON s.loai_san_id = l.id
        WHERE d.trang_thai != 'da_huy'
        GROUP BY l.id
        ORDER BY so_luot DESC
    ")->fetchAll();
}
// Tạo thông báo mới
function taoThongBao($userId, $tieuDe, $noiDung, $datSanId = null) {
    global $pdo;
    $stmt = $pdo->prepare("
        INSERT INTO thong_bao (user_id, tieu_de, noi_dung, dat_san_id)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$userId, $tieuDe, $noiDung, $datSanId]);
}

// Lấy danh sách thông báo của 1 người dùng
function layThongBao($userId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT * FROM thong_bao
        WHERE user_id = ?
        ORDER BY ngay_tao DESC
        LIMIT 20
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Đếm số thông báo chưa đọc
function demThongBaoChuaDoc($userId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as tong
        FROM thong_bao
        WHERE user_id = ? AND da_doc = 0
    ");
    $stmt->execute([$userId]);
    return $stmt->fetch()['tong'];
}

// Đánh dấu tất cả đã đọc
function danhDauDaDoc($userId) {
    global $pdo;
    $pdo->prepare("
        UPDATE thong_bao SET da_doc = 1
        WHERE user_id = ?
    ")->execute([$userId]);
}

// Đánh dấu 1 thông báo đã đọc
function danhDauMotDaDoc($id, $userId) {
    global $pdo;
    $pdo->prepare("
        UPDATE thong_bao SET da_doc = 1
        WHERE id = ? AND user_id = ?
    ")->execute([$id, $userId]);
}
// Gửi tin nhắn chat
function guiTinNhan($userId, $nguoiGui, $noiDung) {
    global $pdo;
    $stmt = $pdo->prepare("
        INSERT INTO chat (user_id, nguoi_gui, noi_dung)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$userId, $nguoiGui, $noiDung]);
    return true;
}

// Lấy lịch sử chat của 1 user
function layLichSuChat($userId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT * FROM chat
        WHERE user_id = ?
        ORDER BY ngay_tao ASC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Đếm tin nhắn chưa đọc của admin
function demTinChuaDoc() {
    global $pdo;
    return $pdo->query("
        SELECT COUNT(*) as tong
        FROM chat
        WHERE nguoi_gui = 'user' AND da_doc = 0
    ")->fetch()['tong'];
}

// Đánh dấu đã đọc tin nhắn của 1 user
function danhDauChatDaDoc($userId) {
    global $pdo;
    $pdo->prepare("
        UPDATE chat SET da_doc = 1
        WHERE user_id = ? AND nguoi_gui = 'user'
    ")->execute([$userId]);
}

// Lấy danh sách user đang chat (dùng cho admin)
function layDanhSachChat() {
    global $pdo;
    return $pdo->query("
        SELECT 
            u.id, u.ho_ten, u.email,
            c.noi_dung as tin_moi_nhat,
            c.ngay_tao as thoi_gian,
            c.nguoi_gui,
            SUM(CASE WHEN c.nguoi_gui = 'user' AND c.da_doc = 0 THEN 1 ELSE 0 END) as chua_doc
        FROM users u
        JOIN chat c ON u.id = c.user_id
        WHERE c.id = (
            SELECT MAX(id) FROM chat c2 WHERE c2.user_id = u.id
        )
        GROUP BY u.id
        ORDER BY c.ngay_tao DESC
    ")->fetchAll();
}