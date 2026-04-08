<?php 
require_once '../config/database.php';
require_once '../layout/header.php';

// Bảo vệ: Chỉ cho phép giáo viên đã đăng nhập
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit();
}

$my_id = $_SESSION['user_id'];

// Lấy danh sách đề thi của giáo viên này
$sql = "SELECT * FROM exams WHERE teacher_id = $my_id ORDER BY id DESC";
$exams = $conn->query($sql);
?>

<div class="container mt-4 pb-5">
    <div class="d-md-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-1">📚 Kho đề thi của tôi</h2>
            <p class="text-muted small">Quản lý và chia sẻ đề thi trắc nghiệm</p>
        </div>
        <div class="d-flex gap-2">
            <a href="create_exam.php" class="btn btn-outline-success fw-bold shadow-sm">
                <i class="bi bi-plus-circle"></i> 1. Tạo đề mới
            </a>
            <a href="smart_import.php" class="btn btn-success fw-bold shadow-sm">
                <i class="bi bi-file-earmark-word"></i> 2. Nhập đề từ Word
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">ID</th>
                        <th>Thông tin đề thi</th>
                        <th>Thời gian</th>
                        <th>Trộn đề</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($exams && $exams->num_rows > 0): ?>
                        <?php while($row = $exams->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-3 text-muted">#<?php echo $row['id']; ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['title']); ?></div>
                                <span class="badge bg-light text-primary border small">Đề thi số <?php echo $row['id']; ?></span>
                            </td>
                            <td>
                                <i class="bi bi-clock-history me-1"></i> <?php echo $row['time_limit']; ?> phút
                            </td>
                            <td>
                                <?php if($row['is_shuffled']): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="bi bi-shuffle"></i> Đã bật
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary border">Tắt</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <button onclick="copyLink(<?php echo $row['id']; ?>)" class="btn btn-sm btn-primary shadow-sm" title="Lấy link thi">
                                        <i class="bi bi-link-45deg"></i> Link
                                    </button>
                                    
                                    <a href="results.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info text-white shadow-sm" title="Xem bảng điểm">
                                        <i class="bi bi-bar-chart-fill"></i> Điểm
                                    </a>

                                    <a href="delete_exam.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger shadow-sm" 
                                       onclick="return confirm('Bạn chắc chắn muốn xóa đề thi này và TOÀN BỘ câu hỏi bên trong?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center p-5 text-muted">
                                <i class="bi bi-folder-x display-4"></i>
                                <p class="mt-2">Bạn chưa có đề thi nào. Hãy bấm <b>"Tạo đề mới"</b> trước nhé!</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function copyLink(id) {
    let origin = window.location.origin;
    let path = window.location.pathname;
    // Tự động nhận diện thư mục gốc của bạn (vanehoai-exam)
    let directory = path.substring(0, path.lastIndexOf('/teacher')); 
    
    let url = origin + directory + "/student/join_exam.php?id=" + id;
    
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(url).then(() => {
            alert("✅ Đã copy link bài thi!\nID đề: " + id + "\nLink: " + url);
        });
    } else {
        // Cách dự phòng cho trình duyệt không hỗ trợ Clipboard API
        let textArea = document.createElement("textarea");
        textArea.value = url;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        alert("✅ Đã copy link bài thi: " + url);
    }
}
</script>

<?php require_once '../layout/footer.php'; ?>