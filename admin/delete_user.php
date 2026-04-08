<?php
require '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') die("Từ chối!");

$u_id = $_GET['id'] ?? 0;

if ($u_id > 0) {
    // 1. Nếu là giáo viên, xóa luôn các đề thi của họ
    $conn->query("DELETE FROM exams WHERE teacher_id = $u_id");
    // 2. Nếu là học sinh, xóa kết quả thi
    $conn->query("DELETE FROM results WHERE student_name = (SELECT username FROM users WHERE id = $u_id)");
    // 3. Xóa tài khoản
    $conn->query("DELETE FROM users WHERE id = $u_id");
}

header("Location: manage_users.php");
exit();