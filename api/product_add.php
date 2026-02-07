<?php
require_once "db.php";
$ten_sp   = $_POST['ten_sp'];
$gia_ban  = $_POST['gia_ban'];
$so_luong = $_POST['so_luong'];
$id_dm    = $_POST['id_danh_muc'];

$stmt = $conn->prepare("INSERT INTO san_pham (ten_sp, gia_ban, so_luong_kho, id_danh_muc) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sdii", $ten_sp, $gia_ban, $so_luong, $id_dm);
echo json_encode(["status" => $stmt->execute()]);
?>