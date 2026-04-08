<?php
require '../config/database.php';
require '../layout/header.php';

// 1. Lấy thông tin từ Session và URL
$exam_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

if ($exam_id == 0) {
    die("<div class='alert alert-danger mt-3'>ID đề thi không hợp lệ!</div>");
}

// 2. KIỂM TRA QUYỀN TRUY CẬP (QUAN TRỌNG)
// Nếu KHÔNG PHẢI Admin, thì mới bắt đầu kiểm tra xem có phải chủ đề thi không
if ($user_role !== 'admin') {
    $check_owner = $conn->query("SELECT id FROM exams WHERE id = $exam_id AND teacher_id = $user_id");
    if ($check_owner->num_rows == 0) {
        die("<div class='alert alert-danger mt-3 text-center'>
                <h3>⚠️ Truy cập bị chặn!</h3>
                <p>Bạn không có quyền xem kết quả của đề thi này.</p>
                <a href='dashboard.php' class='btn btn-primary'>Quay lại</a>
             </div>");
    }
}

// 3. LẤY THÔNG TIN ĐỀ THI
$exam_info = $conn->query("SELECT title FROM exams WHERE id = $exam_id")->fetch_assoc();

// 4. LẤY DANH SÁCH ĐIỂM
$results = $conn->query("SELECT * FROM results WHERE exam_id = $exam_id ORDER BY submit_time DESC");
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary">Kết quả thi: <?php echo htmlspecialchars($exam_info['title']); ?></h2>
            <?php if($user_role == 'admin'): ?>
                <span class="badge bg-danger">Chế độ xem của Admin</span>
            <?php endif; ?>
        </div>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer"></i> In bảng điểm
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th class="ps-4">STT</th>
                    <th>Tên thí sinh</th>
                    <th>Điểm số</th>
                    <th>Thời gian nộp bài</th>
                    <th class="text-center">Xếp loại</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($results->num_rows > 0): ?>
                    <?php $stt = 1; while($row = $results->fetch_assoc()): ?>
                    <tr>
                        <td class="ps-4"><?php echo $stt++; ?></td>
                        <td><b class="text-dark"><?php echo htmlspecialchars($row['student_name']); ?></b></td>
                        <td>
                            <h5 class="mb-0 fw-bold <?php echo $row['score'] >= 5 ? 'text-success' : 'text-danger'; ?>">
                                <?php echo round($row['score'], 2); ?>
                            </h5>
                        </td>
                        <td class="text-muted"><?php echo date("d/m/Y H:i", strtotime($row['submit_time'])); ?></td>
                        <td class="text-center">
                            <?php if($row['score'] >= 8): ?>
                                <span class="badge bg-success">Giỏi</span>
                            <?php elseif($row['score'] >= 5): ?>
                                <span class="badge bg-primary">Đạt</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Chưa đạt</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted italic">Chưa có học sinh nào tham gia thi đề này.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        <a href="javascript:history.back()" class="btn btn-secondary">← Quay lại</a>
    </div>
</div>

<?php require '../layout/footer.php'; ?>