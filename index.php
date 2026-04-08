<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    // Chưa đăng nhập -> Chuyển đến trang Đăng nhập
    header("Location: login.php");
    exit();
} else {
    // Đã đăng nhập -> Chuyển hướng theo Role
    if ($_SESSION['role'] == 'teacher') {
        header("Location: teacher/dashboard.php");
    } else {
        header("Location: student/exam_list.php");
    }
    exit();
}
?>