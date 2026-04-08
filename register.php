<?php
require 'config/database.php';
$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $role = $_POST['role'];

    // Kiểm tra mật khẩu khớp nhau
    if ($password !== $confirm_password) {
        $msg = "<div class='alert alert-danger'>Mật khẩu xác nhận không khớp!</div>";
    } else {
        $check = $conn->query("SELECT id FROM users WHERE username='$username'");
        if ($check->num_rows > 0) {
            $msg = "<div class='alert alert-danger'>Tên đăng nhập đã tồn tại!</div>";
        } else {
            $sql = "INSERT INTO users (username, password, phone, role) VALUES ('$username', '$password', '$phone', '$role')";
            if ($conn->query($sql)) {
                $msg = "<div class='alert alert-success'>Đăng ký thành công! <a href='login.php'>Đăng nhập ngay</a></div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký Azota Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: #f0f2f5; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .register-card { width: 450px; border-radius: 15px; border:none; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .btn-azota { background: #00bfa5; color: white; font-weight: bold; }
        .input-group-text { cursor: pointer; background: white; }
    </style>
</head>
<body>
<div class="card register-card p-4">
    <h2 class="text-center fw-bold mb-4" style="color: #00bfa5;">ĐĂNG KÝ</h2>
    <?php echo $msg; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">Tên đăng nhập</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">Số điện thoại (Để lấy lại mật khẩu)</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">Mật khẩu</label>
            <div class="input-group">
                <input type="password" name="password" id="pwd" class="form-control" required>
                <span class="input-group-text" onclick="togglePwd('pwd', this)"><i class="bi bi-eye"></i></span>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">Xác nhận mật khẩu</label>
            <div class="input-group">
                <input type="password" name="confirm_password" id="cpwd" class="form-control" required>
                <span class="input-group-text" onclick="togglePwd('cpwd', this)"><i class="bi bi-eye"></i></span>
            </div>
        </div>
        <div class="mb-4 p-2 border rounded bg-light">
            <label class="small fw-bold d-block mb-2">Bạn là:</label>
            <input type="radio" name="role" value="student" id="st" checked> <label for="st" class="me-3">Học sinh</label>
            <input type="radio" name="role" value="teacher" id="tc"> <label for="tc">Giáo viên</label>
        </div>
        <button type="submit" class="btn btn-azota w-100 py-2">ĐĂNG KÝ</button>
    </form>
    <p class="text-center mt-3 small">Đã có tài khoản? <a href="login.php" class="text-decoration-none" style="color:#00bfa5;">Đăng nhập</a></p>
</div>

<script>
function togglePwd(id, el) {
    let input = document.getElementById(id);
    let icon = el.querySelector('i');
    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = "password";
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
</body>
</html>