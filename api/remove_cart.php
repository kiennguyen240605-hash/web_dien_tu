<?php
session_start();
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if (isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]); // Xóa khỏi Session
}

// Trả về thành công
echo json_encode(["status" => "success"]);
?>