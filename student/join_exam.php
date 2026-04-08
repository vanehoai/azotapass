<?php
require '../config/database.php';

$exam_id = $_GET['id'] ?? 0;

if ($exam_id == 0) {
    die("Đường dẫn không hợp lệ!");
}

// Nếu chưa đăng nhập, chuyển sang trang login và kèm theo tham số quay lại
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php?redirect_exam=$exam_id");
    exit();
}

// Nếu đã đăng nhập, đẩy thẳng vào trang làm bài
header("Location: do_exam.php?id=$exam_id");
exit();