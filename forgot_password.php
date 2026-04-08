<?php
require 'config/database.php';

$msg = '';
$step = 1; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Bước 1: Xác minh cả Username VÀ Số điện thoại
    if (isset($_POST['check_user'])) {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);

        $sql = "SELECT id FROM users WHERE username='$username' AND phone='$phone'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $_SESSION['reset_user'] = $username;
            $step = 2;
        } else {
            $msg = "<div class='alert alert-danger'>Thông tin tài khoản hoặc số điện thoại không khớp!</div>";
        }
    }

    // Bước 2: Đổi mật khẩu
    if (isset($_POST['reset_pwd'])) {
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        $username = $_SESSION['reset_user'];

        if ($new_password === $confirm_password) {
            $sql = "UPDATE users SET password='$new_password' WHERE username='$username'";
            if ($conn->query($sql)) {
                $msg = "<div class='alert alert-success'>✅ Đổi mật khẩu thành công! <a href='login.php'>Đăng nhập ngay</a></div>";
                unset($_SESSION['reset_user']);
                $step = 3; 
            }
        } else {
            $msg = "<div class='alert alert-danger'>Mật khẩu xác nhận không khớp!</div>";
            $step = 2;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lấy lại mật khẩu an toàn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .reset-card { width: 100%; max-width: 400px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border: none; }
        .btn-azota { background: #00bfa5; color: white; border: none; }
    </style>
</head>
<body>

<div class="card reset-card p-4">
    <h3 class="text-center fw-bold mb-4" style="color: #00bfa5;">Xác minh danh tính</h3>
    
    <?php echo $msg; ?>

    <?php if ($step == 1): ?>
        <form method="POST">
            <p class="text-muted small">Để bảo mật, vui lòng nhập chính xác thông tin đăng ký.</p>
            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập" required>
            </div>
            <div class="mb-3">
                <input type="text" name="phone" class="form-control" placeholder="Số điện thoại đã đăng ký" required>
            </div>
            <button type="submit" name="check_user" class="btn btn-azota w-100">Xác minh tài khoản</button>
        </form>
    <?php endif; ?>

    <?php if ($step == 2): ?>
        <form method="POST">
            <p class="text-center text-success small">Xác minh thành công cho: <b><?php echo $_SESSION['reset_user']; ?></b></p>
            <div class="mb-3">
                <input type="password" name="new_password" class="form-control" placeholder="Mật khẩu mới" required>
            </div>
            <div class="mb-3">
                <input type="password" name="confirm_password" class="form-control" placeholder="Xác nhận mật khẩu mới" required>
            </div>
            <button type="submit" name="reset_pwd" class="btn btn-azota w-100">Cập nhật mật khẩu</button>
        </form>
    <?php endif; ?>

    <div class="text-center mt-3">
        <a href="login.php" class="text-decoration-none small text-muted">Quay lại Đăng nhập</a>
    </div>
</div>

</body>
</html>