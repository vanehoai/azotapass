<?php
require '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    die("Bạn không có quyền!");
}

$exam_id = $_GET['id'] ?? 0;
$my_id = $_SESSION['user_id'];

// KIỂM TRA QUYỀN SỞ HỮU: Chỉ xóa nếu đề đó đúng là của tôi tạo ra
$check = $conn->query("SELECT id FROM exams WHERE id = $exam_id AND teacher_id = $my_id");

if ($check->num_rows > 0) {
    $conn->query("DELETE FROM questions WHERE exam_id = $exam_id");
    $conn->query("DELETE FROM results WHERE exam_id = $exam_id");
    $conn->query("DELETE FROM exams WHERE id = $exam_id");
    header("Location: dashboard.php");
} else {
    // Nếu gõ bậy ID của giáo viên khác
    die("Lỗi: Bạn không có quyền xóa đề thi của đồng nghiệp!");
}