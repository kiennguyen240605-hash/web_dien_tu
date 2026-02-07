<?php
session_start();
session_unset(); // Xóa tất cả các biến session
session_destroy(); // Hủy bỏ phiên làm việc
header("Location: ../Login.html"); // Quay về trang đăng nhập
exit();
?>