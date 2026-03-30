<?php
require_once 'includes/functions.php';

if (!daDangNhap()) {
    http_response_code(403);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $noiDung = trim($_POST['noi_dung'] ?? '');
    if (!empty($noiDung)) {
        guiTinNhan($_SESSION['user_id'], 'user', $noiDung);

        // Thông báo cho admin
        $admins = $pdo->query("SELECT id FROM users WHERE vai_tro = 'admin'")->fetchAll();
        foreach ($admins as $admin) {
            taoThongBao(
                $admin['id'],
                '💬 Tin nhắn mới từ ' . $_SESSION['ho_ten'],
                $_SESSION['ho_ten'] . ': ' . $noiDung
            );
        }
        echo json_encode(['ok' => true]);
    }
}