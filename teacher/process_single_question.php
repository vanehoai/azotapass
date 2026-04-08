<?php
require_once '../config/database.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $exam_id = intval($_POST['exam_id']);
    $question = $_POST['q'];
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];
    $d = $_POST['d'];
    $ans = strtoupper($_POST['ans']);

    if ($exam_id > 0 && !empty($question)) {
        // Có đủ 7 cột: exam_id, question, a, b, c, d, correct_answer
        $stmt = $conn->prepare("INSERT INTO questions (exam_id, question, a, b, c, d, correct_answer) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $exam_id, $question, $a, $b, $c, $d, $ans);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'error' => 'Thiếu dữ liệu']);
    }
}
?>