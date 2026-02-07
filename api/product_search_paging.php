<?php
require_once "db.php"; // Kết nối database

$keyword = isset($_GET['keyword']) ? "%".$_GET['keyword']."%" : "%%";
$page    = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit   = 5;
$offset  = ($page - 1) * $limit;

// Đếm tổng sản phẩm khớp từ khóa
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM san_pham WHERE ten_sp LIKE ?");
$stmt->bind_param("s", $keyword);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'];

// Lấy dữ liệu sản phẩm kèm tên danh mục (JOIN)
$sql = "SELECT s.*, d.ten_danh_muc 
        FROM san_pham s 
        JOIN danh_muc d ON s.id_danh_muc = d.id 
        WHERE s.ten_sp LIKE ? 
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $keyword, $limit, $offset);
$stmt->execute();
$data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    "data" => $data, 
    "totalPages" => ceil($total / $limit), 
    "currPage" => $page
]);
?>