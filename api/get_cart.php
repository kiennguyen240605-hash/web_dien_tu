<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// Kiểm tra giỏ hàng có gì không
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo json_encode(["status" => "empty", "data" => [], "total_money" => 0]);
    exit;
}

$cartData = [];
$totalMoney = 0;

foreach ($_SESSION['cart'] as $id => $item) {
    // Tính thành tiền từng món (Giá x Số lượng)
    $itemTotal = $item['price'] * $item['qty'];
    $totalMoney += $itemTotal;

    // Thêm ID và Thành tiền vào để gửi về cho Javascript dùng
    $item['id'] = $id; 
    $item['total_item'] = $itemTotal;
    
    $cartData[] = $item;
}

echo json_encode([
    "status" => "success",
    "data" => $cartData,
    "total_money" => $totalMoney
]);
?>