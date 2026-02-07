<?php
// 1. Kết nối đến Database qlsale
require_once "db.php"; 

// 2. Lấy mảng ID được gửi từ Ajax
$ids = isset($_POST['ids']) ? $_POST['ids'] : [];

if (!empty($ids) && is_array($ids)) {
    // 3. Chuyển mảng ID thành chuỗi cách nhau bởi dấu phẩy (vd: 1,2,3) để dùng trong SQL
    $str_ids = implode(",", array_map('intval', $ids));
    
    // 4. Thực hiện câu lệnh DELETE với điều kiện IN
    $sql = "DELETE FROM nguoi_dung WHERE id IN ($str_ids)";
    
    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Đã xóa " . count($ids) . " tài khoản."]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Không có ID nào được chọn!"]);
}
?>