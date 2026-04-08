<?php
require '../config/database.php';
require '../layout/header.php';

if (!isset($_SESSION['username'])) die("Lỗi truy cập!");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $exam_id = $_POST['exam_id'];
    $user_ans = $_POST['ans'] ?? []; 
    $student = $_SESSION['username'];
    
    $score = 0;
    $review_data = [];

    $res = $conn->query("SELECT * FROM questions WHERE exam_id = $exam_id");
    $total = $res->num_rows;

    while ($row = $res->fetch_assoc()) {
        $id = $row['id'];
        $correct = strtolower(trim($row['correct_answer']));
        $user_choice = isset($user_ans[$id]) ? strtolower(trim($user_ans[$id])) : '';
        
        $is_correct = ($user_choice == $correct);
        if ($is_correct) $score++;

        $row['user_choice'] = $user_choice;
        $row['is_correct'] = $is_correct;
        $review_data[] = $row;
    }

    $final_grade = ($total > 0) ? ($score / $total) * 10 : 0;
    $conn->query("INSERT INTO results (exam_id, student_name, score, submit_time) VALUES ($exam_id, '$student', $final_grade, NOW())");
?>

<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card p-4 shadow border-0 text-center mb-4">
            <h2 class="text-success">Kết quả: <?php echo round($final_grade, 2); ?> điểm</h2>
            <h4>Đúng <?php echo $score; ?> / <?php echo $total; ?> câu</h4>
            <a href="exam_list.php" class="btn btn-outline-primary mt-3">Về danh sách đề</a>
        </div>

        <h4 class="mb-3">Chi tiết bài làm:</h4>
        <?php foreach ($review_data as $q): ?>
            <div class="card mb-3 border-2 <?php echo $q['is_correct'] ? 'border-success' : 'border-danger'; ?>">
                <div class="card-body">
                    <h6><?php echo htmlspecialchars($q['question']); ?></h6>
                    <div class="ms-3 mt-2">
                        <?php foreach (['a','b','c','d'] as $k): 
                            $color = "";
                            if ($k == $q['correct_answer']) $color = "text-success fw-bold";
                            if ($k == $q['user_choice'] && !$q['is_correct']) $color = "text-danger fw-bold";
                        ?>
                            <p class="mb-1 <?php echo $color; ?>">
                                <?php echo strtoupper($k); ?>. <?php echo htmlspecialchars($q[$k]); ?>
                                <?php if($k == $q['user_choice']) echo " (Bạn chọn)"; ?>
                            </p>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php 
}
require '../layout/footer.php'; 
?>