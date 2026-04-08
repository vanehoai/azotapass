<?php
require '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') die("Từ chối!");

$u_id = $_GET['id'] ?? 0;
$default_pwd = "123"; // Mật khẩu mặc định sau khi reset

if ($u_id > 0) {
    $conn->query("UPDATE users SET password = '$default_pwd' WHERE id = $u_id");
    echo "<script>alert('Đã reset mật khẩu thành công!'); window.location.href='manage_users.php';</script>";
}
?>