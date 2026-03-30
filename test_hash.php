<?php
$matKhau = '123456';
$hash = password_hash($matKhau, PASSWORD_DEFAULT);
echo "Hash mới: " . $hash;
echo "<br><br>";
echo "Kiểm tra: " . (password_verify($matKhau, $hash) ? '✅ Đúng' : '❌ Sai');
?>