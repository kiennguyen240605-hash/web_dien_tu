<?php
// Kết nối Database
include "db.php"; 

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 1. Lấy category_id của sản phẩm hiện tại
$sql1 = "SELECT category_id FROM products WHERE id = $id";
$res1 = $conn->query($sql1);

if ($res1 && $res1->num_rows > 0) {
    $currentProduct = $res1->fetch_assoc();
    $catId = $currentProduct['category_id'];

    // 2. Lấy 4 sản phẩm cùng danh mục (Trừ chính nó ra)
    $sql2 = "SELECT * FROM products WHERE category_id = $catId AND id != $id LIMIT 4";
    $res2 = $conn->query($sql2);

    $data = [];
    while ($row = $res2->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
} else {
    echo json_encode([]);
}
?>