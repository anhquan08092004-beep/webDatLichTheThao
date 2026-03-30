<?php
require_once 'includes/functions.php';

$so = demThongBaoChuaDoc(2);
$ds = layThongBao(2);

echo "Số chưa đọc: " . $so . "<br>";
echo "Tổng thông báo: " . count($ds) . "<br>";
var_dump($ds);
?>