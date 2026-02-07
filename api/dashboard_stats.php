<?php
require_once "db.php"; // Kết nối database qlsale

// Đếm tổng số người dùng
$userCount = $conn->query("SELECT COUNT(*) as total FROM nguoi_dung")->fetch_assoc()['total'];

// Đếm tổng số sản phẩm
$productCount = $conn->query("SELECT COUNT(*) as total FROM san_pham")->fetch_assoc()['total'];

// Đếm tổng số hóa đơn
$orderCount = $conn->query("SELECT COUNT(*) as total FROM hoa_don")->fetch_assoc()['total'];

// Tính tổng doanh thu
$revenue = $conn->query("SELECT SUM(tong_tien) as total FROM hoa_don")->fetch_assoc()['total'];

echo json_encode([
    "users" => $userCount,
    "products" => $productCount,
    "orders" => $orderCount,
    "revenue" => number_format($revenue ?? 0, 0, ',', '.') . " VNĐ"
]);
?>