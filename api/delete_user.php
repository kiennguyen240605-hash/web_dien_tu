<?php
require_once "db.php"; // Kết nối database

// Lấy ID người dùng cần xóa từ yêu cầu POST
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id > 0) {
    // Thực hiện lệnh xóa trong bảng nguoi_dung
    $sql = "DELETE FROM nguoi_dung WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID không hợp lệ"]);
}
?>