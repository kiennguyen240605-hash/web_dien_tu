<?php
// Tắt báo lỗi rác để tránh hỏng JSON
error_reporting(0);
header('Content-Type: application/json'); // Bắt buộc khai báo JSON

require_once "db.php";

// Kiểm tra dữ liệu đầu vào
if (!isset($_POST['username']) || !isset($_POST['role'])) {
    echo json_encode(["status" => "error", "message" => "Thiếu dữ liệu gửi lên!"]);
    exit();
}

$user = $_POST['username'];
$role = (int)$_POST['role'];
$pass = "123456"; // Mật khẩu mặc định

// Kiểm tra trùng tên đăng nhập (Tránh lỗi Duplicate Entry)
$check = $conn->prepare("SELECT id FROM nguoi_dung WHERE ten_dang_nhap = ?");
$check->bind_param("s", $user);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Tên tài khoản '$user' đã tồn tại!"]);
    exit();
}

// Thêm mới
$stmt = $conn->prepare("INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, id_vai_tro) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $user, $pass, $role);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Lỗi SQL: " . $stmt->error]);
}
?>