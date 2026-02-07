<?php
session_start(); // Bắt đầu phiên làm việc
require_once "db.php"; // Kết nối qlsale

$user = $_POST['username'];
$pass = $_POST['password'];

// Kiểm tra trong bảng nguoi_dung
$stmt = $conn->prepare("SELECT id, ten_dang_nhap, id_vai_tro FROM nguoi_dung WHERE ten_dang_nhap = ? AND mat_khau = ?");
$stmt->bind_param("ss", $user, $pass);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $userData = $result->fetch_assoc();
    $_SESSION['user_id'] = $userData['id'];
    $_SESSION['role_id'] = $userData['id_vai_tro'];
    echo json_encode(["status" => "success", "role" => $userData['id_vai_tro']]);
} else {
    echo json_encode(["status" => "error", "message" => "Tên đăng nhập hoặc mật khẩu sai!"]);
}
?>