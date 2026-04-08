<?php
session_start();
require_once '../config/database.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Chưa đăng nhập!']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $time = intval($_POST['time']);
    $teacher_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO exams (title, time_limit, teacher_id, is_shuffled) VALUES (?, ?, ?, 1)");
    $stmt->bind_param("sii", $title, $time, $teacher_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'id' => $stmt->insert_id]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
    $stmt->close();
}
?>