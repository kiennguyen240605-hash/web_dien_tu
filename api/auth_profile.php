<?php
// 1. Bắt đầu phiên làm việc để lấy thông tin đăng nhập
session_start();
require_once "db.php"; // Kết nối database qlsale

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Chưa đăng nhập!"]);
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Xử lý yêu cầu lấy thông tin cá nhân (GET)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Lấy tên đăng nhập và ID vai trò từ bảng nguoi_dung
    $stmt = $conn->prepare("SELECT id_vai_tro, ten_dang_nhap FROM nguoi_dung WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($data = $result->fetch_assoc()) {
        echo json_encode($data); // Trả về JSON cho Javascript xử lý phân quyền
    } else {
        echo json_encode(["status" => "error", "message" => "Không tìm thấy người dùng!"]);
    }
} 

// 3. Xử lý yêu cầu đổi mật khẩu (POST)
else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_pass = isset($_POST['new_password']) ? $_POST['new_password'] : '';

    if (empty($new_pass)) {
        echo json_encode(["status" => "error", "message" => "Mật khẩu không được để trống!"]);
        exit();
    }

    // Cập nhật mật khẩu mới vào bảng nguoi_dung trong SQL
    $stmt = $conn->prepare("UPDATE nguoi_dung SET mat_khau = ? WHERE id = ?");
    $stmt->bind_param("si", $new_pass, $user_id);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Đổi mật khẩu thành công!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Lỗi cập nhật: " . $conn->error]);
    }
}
?>