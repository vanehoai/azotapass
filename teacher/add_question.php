<?php 
require_once '../config/database.php';
require_once '../layout/header.php';

// 1. Kiểm tra quyền truy cập
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit();
}

// 2. Lấy exam_id từ URL và kiểm tra tính hợp lệ
if (!isset($_GET['exam_id'])) {
    die("<div class='container mt-5 alert alert-danger'>Lỗi: Không tìm thấy mã đề thi!</div>");
}
$exam_id = intval($_GET['exam_id']);

// 3. Lấy tiêu đề đề thi
$exam_query = $conn->query("SELECT title FROM exams WHERE id = $exam_id");
if ($exam_query->num_rows == 0) {
    die("<div class='container mt-5 alert alert-danger'>Lỗi: Đề thi không tồn tại!</div>");
}
$exam_title = $exam_query->fetch_assoc()['title'];

$msg = '';

// 4. Xử lý lưu câu hỏi thủ công
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question = $conn->real_escape_string($_POST['question']);
    $a = $conn->real_escape_string($_POST['a']);
    $b = $conn->real_escape_string($_POST['b']);
    $c = $conn->real_escape_string($_POST['c']);
    $d = $conn->real_escape_string($_POST['d']);
    $correct = strtoupper($_POST['correct']); // Lưu dạng A, B, C, D

    // Đồng bộ tên cột: question_text, option_a, option_b...
    $sql = "INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_option) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssss", $exam_id, $question, $a, $b, $c, $d, $correct);

    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success fw-bold shadow-sm'>✅ Đã lưu câu hỏi thành công!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Lỗi: " . $conn->error . "</div>";
    }
}
?>

<div class="container mt-4 pb-5">
    <div class="mb-3">
        <a href="dashboard.php" class="text-decoration-none text-muted small fw-bold">
            <i class="bi bi-arrow-left"></i> Quay lại Kho đề thi
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-primary mb-0">
                    <i class="bi bi-patch-plus me-2"></i>Thêm câu hỏi: <span class="text-dark"><?php echo htmlspecialchars($exam_title); ?></span>
                </h4>
                <span class="badge bg-light text-primary border">ID Đề: <?php echo $exam_id; ?></span>
            </div>

            <div class="alert alert-primary border-0 shadow-sm rounded-3 p-4 mb-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="fw-bold"><i class="bi bi-magic me-2"></i>Bạn muốn nhập đề từ file Word?</h5>
                        <p class="mb-md-0 small">Hệ thống hỗ trợ bóc tách tự động 50 câu hỏi từ file .docx cực nhanh, không lo lỗi server.</p>
                    </div>
                    <div class="col-md-4 text-md-end text-center">
                        <a href="smart_import.php?exam_id=<?php echo $exam_id; ?>" class="btn btn-primary fw-bold px-4">
                             <i class="bi bi-file-earmark-word"></i> Nhập file Word
                        </a>
                    </div>
                </div>
            </div>

            <hr class="my-4 text-muted">

            <h5 class="fw-bold mb-3 text-secondary">Hoặc nhập thủ công từng câu:</h5>
            <?php echo $msg; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nội dung câu hỏi:</label>
                    <textarea name="question" class="form-control" rows="3" placeholder="Nhập nội dung câu hỏi tại đây..." required></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="small fw-bold">Đáp án A:</label>
                        <input type="text" name="a" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="small fw-bold">Đáp án B:</label>
                        <input type="text" name="b" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="small fw-bold">Đáp án C:</label>
                        <input type="text" name="c" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="small fw-bold">Đáp án D:</label>
                        <input type="text" name="d" class="form-control" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-danger">Chọn đáp án đúng:</label>
                    <div class="d-flex gap-3 justify-content-between bg-light p-3 rounded border border-danger-subtle">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="correct" id="cA" value="A" required>
                            <label class="form-check-label fw-bold" for="cA">A</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="correct" id="cB" value="B">
                            <label class="form-check-label fw-bold" for="cB">B</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="correct" id="cC" value="C">
                            <label class="form-check-label fw-bold" for="cC">C</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="correct" id="cD" value="D">
                            <label class="form-check-label fw-bold" for="cD">D</label>
                        </div>
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success btn-lg fw-bold shadow-sm">
                        <i class="bi bi-save me-2"></i> Lưu câu hỏi này
                    </button>
                    <a href="dashboard.php" class="btn btn-link text-muted small text-decoration-none mt-2">Tôi đã nhập xong, quay lại danh sách đề thi</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../layout/footer.php'; ?>