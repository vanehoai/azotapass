<?php
require '../config/database.php';

// Kiểm tra quyền Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Bạn không có quyền thực hiện hành động này!");
}

$exam_id = $_GET['id'] ?? 0;

if ($exam_id > 0) {
    // Xóa tất cả dữ liệu liên quan đến đề thi này
    $conn->query("DELETE FROM questions WHERE exam_id = $exam_id");
    $conn->query("DELETE FROM results WHERE exam_id = $exam_id");
    $conn->query("DELETE FROM exams WHERE id = $exam_id");
    
    header("Location: dashboard.php?msg=success");
} else {
    header("Location: dashboard.php?msg=error");
}
exit();