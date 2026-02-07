<?php
session_start();
include "db.php"; 

$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$star = isset($_POST['star']) ? intval($_POST['star']) : 0;

if ($product_id <= 0 || $star < 1 || $star > 5) {
    echo json_encode(["status" => "error", "message" => "Dữ liệu sai"]);
    exit;
}

// Khởi tạo mảng lưu lịch sử đánh giá nếu chưa có
if (!isset($_SESSION['user_ratings'])) {
    $_SESSION['user_ratings'] = []; // Dạng: [id_san_pham => so_sao]
}

// Kiểm tra xem đã đánh giá chưa
if (isset($_SESSION['user_ratings'][$product_id])) {
    echo json_encode(["status" => "error", "message" => "Bạn đã đánh giá sản phẩm này rồi!"]);
    exit;
}

// Update Database
$sql = "
    UPDATE products
    SET 
        rating = (rating * rating_count + $star) / (rating_count + 1),
        rating_count = rating_count + 1
    WHERE id = $product_id
";

if ($conn->query($sql)) {
    // QUAN TRỌNG: Lưu chính xác số sao người dùng đã chọn vào Session
    $_SESSION['user_ratings'][$product_id] = $star;

    // Trả về kết quả mới nhất
    $res = $conn->query("SELECT rating, rating_count FROM products WHERE id=$product_id");
    $data = $res->fetch_assoc();

    echo json_encode([
        "status" => "success",
        "message" => "Đánh giá thành công!",
        "rating" => $data['rating'],
        "rating_count" => $data['rating_count']
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Lỗi hệ thống"]);
}
?>