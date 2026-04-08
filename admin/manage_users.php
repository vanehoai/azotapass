<?php 
require '../config/database.php';
require '../layout/header.php';

// Bảo mật: Chỉ Admin mới được vào
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Lấy danh sách tất cả người dùng (Trừ chính Admin đang đăng nhập để tránh tự xóa mình)
$current_admin_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id != $current_admin_id ORDER BY id DESC";
$res = $conn->query($sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">👥 Quản lý người dùng</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">← Quay lại Dashboard</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Tên đăng nhập</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Vai trò</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = $res->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $user['id']; ?></td>
                        <td><b class="text-dark"><?php echo htmlspecialchars($user['username']); ?></b></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone'] ?? 'Chưa cập nhật'); ?></td>
                        <td>
                            <?php 
                                if($user['role'] == 'teacher') echo '<span class="badge bg-warning text-dark">Giáo viên</span>';
                                elseif($user['role'] == 'admin') echo '<span class="badge bg-danger">Admin</span>';
                                else echo '<span class="badge bg-primary">Học sinh</span>';
                            ?>
                        </td>
                        <td class="text-center">
                            <button onclick="resetPwd(<?php echo $user['id']; ?>, '<?php echo $user['username']; ?>')" class="btn btn-sm btn-outline-info">Reset Pwd</button>
                            <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc chắn muốn XÓA VĨNH VIỄN người dùng này?')">Xóa</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function resetPwd(id, name) {
    if(confirm("Bạn muốn đặt lại mật khẩu cho '" + name + "' thành '123456' ?")) {
        window.location.href = "reset_pwd_admin.php?id=" + id;
    }
}
</script>
<?php require '../layout/footer.php'; ?>