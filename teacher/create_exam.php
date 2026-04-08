<?php 
require_once '../config/database.php';
require_once '../layout/header.php';

// Bảo vệ: Chỉ cho phép giáo viên truy cập
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit();
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $time = intval($_POST['time_limit']);
    $teacher_id = $_SESSION['user_id'];
    $is_shuffled = isset($_POST['is_shuffled']) ? 1 : 0;

    // Lưu vào Database kèm cột is_shuffled
    $stmt = $conn->prepare("INSERT INTO exams (title, time_limit, teacher_id, is_shuffled) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siii", $title, $time, $teacher_id, $is_shuffled);
    
    if ($stmt->execute()) {
        $new_exam_id = $stmt->insert_id; 
        // Sau khi tạo xong "vỏ" đề thi, chuyển hướng sang trang chọn cách nhập câu hỏi
        header("Location: dashboard.php?msg=success&new_id=$new_exam_id");
        exit();
    } else {
        $error = "Lỗi hệ thống: " . $conn->error;
    }
}
?>

<div class="container mt-4 pb-5">
    <div class="mb-4">
        <a href="dashboard.php" class="text-decoration-none text-muted small fw-bold">
            <i class="bi bi-arrow-left"></i> Quay lại Kho đề thi
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-primary text-white py-3 border-0">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i> Thiết lập đề thi mới</h5>
                </div>
                
                <div class="card-body p-4">
                    <?php if($error): ?>
                        <div class="alert alert-danger small"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Tên bài kiểm tra</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-journal-text text-primary"></i></span>
                                <input type="text" name="title" class="form-control border-start-0 ps-0" 
                                       placeholder="Ví dụ: Kiểm tra môn Lịch sử Đảng" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Thời gian làm bài (Phút)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-stopwatch text-primary"></i></span>
                                <input type="number" name="time_limit" class="form-control border-start-0 ps-0" 
                                       value="45" min="1" required>
                            </div>
                            <div class="form-text small">Hệ thống sẽ tự động thu bài khi hết giờ.</div>
                        </div>

                        <div class="mb-4 p-3 bg-light rounded-3 border border-dashed">
                            <div class="form-check form-switch d-flex align-items-center gap-3">
                                <input class="form-check-input" type="checkbox" name="is_shuffled" id="shuffleCheck" 
                                       value="1" checked style="width: 2.5em; height: 1.25em; cursor: pointer;">
                                <div>
                                    <label class="form-check-label fw-bold text-danger mb-0" for="shuffleCheck" style="cursor: pointer;">
                                        Xáo trộn câu hỏi và đáp án
                                    </label>
                                    <p class="text-muted small mb-0">Học sinh sẽ nhận được các bộ đề với thứ tự khác nhau.</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm">
                                <i class="bi bi-check-circle-fill me-2"></i> Khởi tạo đề thi
                            </button>
                            <p class="text-center text-muted small mt-2">
                                Bước tiếp theo: Bạn sẽ được chọn nhập 50 câu từ Word hoặc thêm thủ công.
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Bo góc và đổ bóng nhẹ cho input cho giống Azota thật */
    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
    }
    .border-dashed { border-style: dashed !important; }
</style>

<?php require_once '../layout/footer.php'; ?>