<?php 
require '../config/database.php';
require '../layout/header.php';

// 1. CHỐT CHẶN BẢO MẬT: Chỉ Admin mới được vào
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// 2. LẤY SỐ LIỆU THỐNG KÊ (Dành cho các thẻ Card)
$total_exams = $conn->query("SELECT COUNT(*) as total FROM exams")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(*) as total FROM users WHERE role != 'admin'")->fetch_assoc()['total'];
$total_results = $conn->query("SELECT COUNT(*) as total FROM results")->fetch_assoc()['total'];

// 3. LẤY DANH SÁCH 10 ĐỀ THI MỚI NHẤT
$sql_exams = "SELECT exams.*, users.username AS gv_name 
              FROM exams 
              JOIN users ON exams.teacher_id = users.id 
              ORDER BY exams.id DESC LIMIT 10";
$recent_exams = $conn->query($sql_exams);
?>

<div class="container mt-4 pb-5">
    <div class="p-4 bg-dark text-white rounded-4 shadow-sm mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">🛡️ BẢNG ĐIỀU KHIỂN QUẢN TRỊ</h2>
            <p class="mb-0 opacity-75">Chào mừng quay trở lại, <b><?php echo $_SESSION['username']; ?></b>!</p>
        </div>
        <div class="text-end">
            <span class="badge bg-danger p-2 fs-6">QUYỀN TỐI CAO</span>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white p-3 rounded-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-uppercase opacity-75">Tổng số đề thi</h6>
                        <h2 class="fw-bold mb-0"><?php echo $total_exams; ?></h2>
                    </div>
                    <h1 class="opacity-25"><i class="bi bi-file-earmark-text"></i></h1>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white p-3 rounded-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-uppercase opacity-75">Người dùng (GV/HS)</h6>
                        <h2 class="fw-bold mb-0"><?php echo $total_users; ?></h2>
                    </div>
                    <h1 class="opacity-25"><i class="bi bi-people"></i></h1>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning text-dark p-3 rounded-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-uppercase opacity-75">Lượt thi đã thực hiện</h6>
                        <h2 class="fw-bold mb-0"><?php echo $total_results; ?></h2>
                    </div>
                    <h1 class="opacity-25"><i class="bi bi-mortarboard"></i></h1>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-6 mb-3">
            <a href="manage_users.php" class="card border-0 shadow-sm p-4 text-center text-decoration-none hover-card rounded-4">
                <h1 class="mb-2">👥</h1>
                <h4 class="fw-bold text-dark">Quản lý Người dùng</h4>
                <p class="text-muted small mb-0">Xem danh sách, Reset mật khẩu, Xóa tài khoản Giáo viên & Học sinh</p>
            </a>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm p-4 text-center rounded-4 h-100">
                <h1 class="mb-2">📚</h1>
                <h4 class="fw-bold text-dark">Hướng dẫn Quản trị</h4>
                <p class="text-muted small mb-0">Hệ thống đang hoạt động ổn định. Mọi thao tác xóa đề/người dùng đều không thể khôi phục.</p>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="fw-bold mb-0 text-secondary"><i class="bi bi-clock-history me-2"></i>Đề thi mới cập nhật gần đây</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Tên bài thi</th>
                        <th>Giáo viên</th>
                        <th>Thời gian</th>
                        <th class="text-center">Thao tác Admin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $recent_exams->fetch_assoc()): ?>
                    <tr>
                        <td class="ps-4">#<?php echo $row['id']; ?></td>
                        <td><span class="fw-bold text-dark"><?php echo htmlspecialchars($row['title']); ?></span></td>
                        <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($row['gv_name']); ?></span></td>
                        <td><?php echo $row['time_limit']; ?> phút</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="../teacher/results.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">Xem Điểm</a>
                                <a href="delete_exam_admin.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xác nhận xóa đề thi này?')">Xóa Đề</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .hover-card { transition: all 0.3s; background: #fff; }
    .hover-card:hover { transform: translateY(-5px); background: #f8f9fa; box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
</style>

<?php require '../layout/footer.php'; ?>