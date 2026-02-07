<?php
require_once "db.php";

$id       = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$username = $_POST['username'];
$roleId   = (int)$_POST['role'];
$password = "password_hash_1"; // Mật khẩu mặc định giống dữ liệu mẫu của bạn

if ($id > 0) {
    // Nếu có ID thì UPDATE thông tin hiện có
    $sql = "UPDATE nguoi_dung SET ten_dang_nhap = ?, id_vai_tro = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $username, $roleId, $id);
} else {
    // Nếu ID = 0 thì INSERT thêm người mới
    $sql = "INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, id_vai_tro) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $username, $password, $roleId);
}

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>