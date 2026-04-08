<?php
require_once '../config/database.php';
require_once '../layout/header.php';

// Bắt buộc học sinh phải đăng nhập để biết lấy điểm của ai
if (!isset($_SESSION['user_id'])) {
    echo "<div class='container mt-5'><div class='alert alert-danger text-center shadow-sm'>Vui lòng đăng nhập để xem các đề đã làm!</div></div>";
    require_once '../layout/footer.php';
    exit();
}

$student_id = intval($_SESSION['user_id']);

// Lệnh INNER JOIN: Kết hợp bảng exams và bảng kết quả để chỉ lấy đề đã làm
// LƯU Ý CHO IT: Nếu bảng lưu điểm của bạn không tên là `results` (mà tên là `scores` hay `student_results`...), hãy đổi chữ `results` ở dưới cho khớp nhé!
$sql = "SELECT exams.id, exams.title, exams.time_limit, results.score 
        FROM exams 
        INNER JOIN results ON exams.id = results.exam_id 
        WHERE results.student_id = $student_id 
        ORDER BY results.id DESC";
        
$result = $conn->query($sql);
?>

<div class="container mt-5 pb-5">
    <div class="text-center mb-5">
        <h2 class="text-success fw-bold text-uppercase"><i class="bi bi-journal-check"></i> Đề thi đã hoàn thành</h2>
        <p class="text-muted">Danh sách các bài kiểm tra bạn đã nộp và điểm số đạt được</p>
    </div>

    <div class="row g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm h-100 border-0 rounded-4 border-bottom border-success border-4">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-dark mb-3">
                                <?php echo htmlspecialchars($row['title']); ?>
                            </h5>
                            <div class="d-flex align-items-center text-muted mb-2 small">
                                <i class="bi bi-clock-history me-2 text-warning fs-5"></i> 
                                <span>Thời gian: <b><?php echo $row['time_limit']; ?> phút</b></span>
                            </div>
                            
                            <div class="d-flex align-items-center text-success small mb-3">
                                <i class="bi bi-check-circle-fill me-2 fs-5"></i> 
                                <span>Điểm số: <b class="fs-5"><?php echo $row['score']; ?></b> / 10</span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 p-4 pt-0">
                            <button class="btn btn-secondary w-100 fw-bold py-2 rounded-3 shadow-sm" disabled>
                                <i class="bi bi-lock-fill me-1"></i> ĐÃ HOÀN THÀNH
                            </button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="alert alert-warning d-inline-block shadow-sm">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Bạn chưa hoàn thành bài thi nào cả!
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../layout/footer.php'; ?>