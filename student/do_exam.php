<?php
require_once '../config/database.php';
require_once '../layout/header.php';

// Kiểm tra quyền
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    echo "<div class='container mt-5'><div class='alert alert-danger shadow-sm'>Vui lòng đăng nhập bằng tài khoản Học sinh để làm bài!</div></div>";
    require_once '../layout/footer.php';
    exit();
}

$exam_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Lấy đề thi
$exam_query = $conn->query("SELECT * FROM exams WHERE id = $exam_id");
if (!$exam_query || $exam_query->num_rows == 0) {
    echo "<div class='container mt-5'><div class='alert alert-danger shadow-sm'>Đề thi không tồn tại!</div></div>";
    require_once '../layout/footer.php';
    exit();
}
$exam = $exam_query->fetch_assoc();

// Lấy câu hỏi trực tiếp bằng exam_id
$sql = "SELECT * FROM questions WHERE exam_id = $exam_id";
if ($exam['is_shuffled'] == 1) $sql .= " ORDER BY RAND()";
$questions = $conn->query($sql);
?>

<div class="container mt-4 pb-5">
    <div class="card shadow-sm border-0 mb-4 bg-primary text-white rounded-4">
        <div class="card-body d-flex justify-content-between align-items-center p-4">
            <div>
                <h3 class="fw-bold mb-1"><?php echo htmlspecialchars($exam['title']); ?></h3>
                <span class="badge bg-light text-primary">Mã đề: #<?php echo $exam_id; ?></span>
            </div>
            <div class="text-end bg-white text-dark p-3 rounded-3 shadow-sm">
                <div class="small fw-bold text-muted mb-1">THỜI GIAN CÒN LẠI</div>
                <h3 class="mb-0 fw-bold text-danger" id="timer"><?php echo $exam['time_limit']; ?>:00</h3>
            </div>
        </div>
    </div>
    
    <form action="submit_exam.php" method="POST" id="examForm">
        <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
        
        <?php if ($questions && $questions->num_rows > 0): ?>
            <?php 
            $stt = 1;
            while ($q = $questions->fetch_assoc()): 
            ?>
                <div class="card mb-4 shadow-sm border-0 rounded-3">
                    <div class="card-header bg-light border-bottom-0 pt-3 pb-0">
                        <p class="fw-bold text-dark fs-5 mb-2">
                            <span class="text-primary">Câu <?php echo $stt++; ?>:</span> 
                            <?php echo nl2br(htmlspecialchars($q['question'])); ?>
                        </p>
                    </div>
                    <div class="card-body bg-light pt-2">
                        <?php 
                        $options = ['A' => $q['a'], 'B' => $q['b'], 'C' => $q['c'], 'D' => $q['d']];
                        foreach ($options as $key => $val): 
                            if(empty(trim($val))) continue; 
                        ?>
                        <div class="form-check mb-3 bg-white p-3 rounded border hover-shadow transition">
                            <input class="form-check-input ms-1 mt-1 cursor-pointer" type="radio" 
                                   name="answers[<?php echo $q['id']; ?>]" 
                                   id="q<?php echo $q['id'].$key; ?>" 
                                   value="<?php echo $key; ?>" style="transform: scale(1.2);">
                            <label class="form-check-label ms-3 w-100 cursor-pointer" for="q<?php echo $q['id'].$key; ?>">
                                <b class="text-primary"><?php echo $key; ?>.</b> <?php echo htmlspecialchars($val); ?>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endwhile; ?>
            
            <div class="sticky-bottom bg-white p-3 border-top shadow-lg mt-5 text-center rounded-top-4">
                <button type="button" onclick="confirmSubmit()" class="btn btn-success btn-lg fw-bold px-5 py-3 shadow w-100 w-md-50">
                    <i class="bi bi-send-check-fill me-2"></i> NỘP BÀI NGAY
                </button>
            </div>

        <?php else: ?>
            <div class='alert alert-warning text-center py-5 shadow-sm rounded-4'>
                <i class='bi bi-exclamation-triangle-fill fs-1 text-warning'></i>
                <h5 class='mt-3 fw-bold'>Đề thi này chưa có nội dung!</h5>
            </div>
        <?php endif; ?>
    </form>
</div>

<script>
let totalSeconds = <?php echo $exam['time_limit'] * 60; ?>;
let timerDisplay = document.getElementById('timer');

let countdown = setInterval(function() {
    totalSeconds--;
    let minutes = Math.floor(totalSeconds / 60);
    let seconds = totalSeconds % 60;
    
    timerDisplay.innerText = (minutes < 10 ? "0" : "") + minutes + ":" + (seconds < 10 ? "0" : "") + seconds;
    
    if (totalSeconds <= 0) {
        clearInterval(countdown);
        alert("Đã hết thời gian làm bài!");
        document.getElementById('examForm').submit();
    }
}, 1000);

function confirmSubmit() {
    if(confirm("Bạn có chắc chắn muốn nộp bài?")) {
        document.getElementById('examForm').submit();
    }
}
</script>

<style>
    .hover-shadow:hover { box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); border-color: #0d6efd !important; }
    .cursor-pointer { cursor: pointer; }
    .transition { transition: all 0.2s ease-in-out; }
</style>

<?php require_once '../layout/footer.php'; ?>