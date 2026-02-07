<?php
session_start();
require "db.php";

$id = intval($_POST['product_id']);

$sql = "SELECT id, product_name, price, image FROM products WHERE id=$id";
$rs = $conn->query($sql);
$p = $rs->fetch_assoc();

if (!$p) {
    echo json_encode(["status"=>"error"]);
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['qty'] += 1;
} else {
    $_SESSION['cart'][$id] = [
        "name" => $p['product_name'],
        "price" => $p['price'],
        "image" => $p['image'],
        "qty" => 1
    ];
}

$total = 0;
foreach ($_SESSION['cart'] as $c) {
    $total += $c['qty'];
}

echo json_encode(["status"=>"success","total"=>$total]);