<?php
require_once "db.php"; // Kết nối database qlsale

// Lấy doanh thu 7 ngày gần nhất
$sql = "SELECT DATE(ngay_lap) as ngay, SUM(tong_tien) as doanh_thu 
        FROM hoa_don 
        GROUP BY DATE(ngay_lap) 
        ORDER BY ngay ASC 
        LIMIT 7";

$result = $conn->query($sql);
$labels = [];
$data = [];

while($row = $result->fetch_assoc()) {
    $labels[] = $row['ngay'];
    $data[] = $row['doanh_thu'];
}

echo json_encode([
    "labels" => $labels,
    "datasets" => $data
]);
?>