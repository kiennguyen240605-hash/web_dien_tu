<?php
include "db.php";

$product_id = $_GET['product_id'];

$sql = "SELECT image_path FROM product_images WHERE product_id = $product_id";
$result = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
echo json_encode($data);