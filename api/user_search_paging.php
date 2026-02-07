<?php
require_once "db.php"; // Gọi file cùng thư mục api

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";
$page    = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit   = 5; 
$offset  = ($page - 1) * $limit;
$search  = "%$keyword%";

// Đếm tổng dòng dựa trên bảng nguoi_dung và vai_tro
$countSql = "SELECT COUNT(*) AS total FROM nguoi_dung u 
             JOIN vai_tro r ON u.id_vai_tro = r.id 
             WHERE u.ten_dang_nhap LIKE ? OR r.ten_vai_tro LIKE ?";
$stmtCount = $conn->prepare($countSql);
$stmtCount->bind_param("ss", $search, $search);
$stmtCount->execute();
$total = $stmtCount->get_result()->fetch_assoc()['total'];
$totalPages = ceil($total / $limit);

// Lấy dữ liệu thực tế khớp với tên cột trong SQL
$sql = "SELECT u.id, u.ten_dang_nhap, r.ten_vai_tro, u.id_vai_tro
        FROM nguoi_dung u 
        JOIN vai_tro r ON u.id_vai_tro = r.id 
        WHERE u.ten_dang_nhap LIKE ? OR r.ten_vai_tro LIKE ?
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $search, $search, $limit, $offset);
$stmt->execute();
$data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

header('Content-Type: application/json');
echo json_encode([
    "data" => $data,
    "totalPages" => (int)$totalPages,
    "currPage" => (int)$page
]);
?>