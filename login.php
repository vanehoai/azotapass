<?php
require 'config/database.php';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; 

    // Truy vấn kiểm tra
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // ĐIỀU HƯỚNG THEO QUYỀN
        if ($user['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } elseif ($user['role'] == 'teacher') {
            header("Location: teacher/dashboard.php");
        } else {
            // Học sinh: Nếu có link redirect thì vào thẳng đề, không thì vào danh sách
            if (isset($_GET['redirect_exam'])) {
                header("Location: student/do_exam.php?id=" . $_GET['redirect_exam']);
            } else {
                header("Location: student/exam_list.php");
            }
        }
        exit();
    } else {
        $error = "Tài khoản hoặc mật khẩu không chính xác!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Azota Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
<div class="card shadow-sm p-4 mx-auto" style="width: 400px; border-radius: 15px;">
    <h2 class="text-center fw-bold mb-4" style="color: #00bfa5;">AZOTA</h2>
    <?php if($error) echo "<div class='alert alert-danger small'>$error</div>"; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">Tên đăng nhập</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">Mật khẩu</label>
            <div class="input-group">
                <input type="password" name="password" id="p" class="form-control" required>
                <span class="input-group-text" style="cursor:pointer" onclick="document.getElementById('p').type=document.getElementById('p').type=='password'?'text':'password'"><i class="bi bi-eye"></i></span>
            </div>
        </div>
        <button type="submit" class="btn btn-success w-100 py-2 fw-bold" style="background:#00bfa5; border:none;">ĐĂNG NHẬP</button>
    </form>
    <div class="text-center mt-3 small">
        Chưa có tài khoản? <a href="register.php" class="text-decoration-none fw-bold" style="color:#00bfa5;">Đăng ký</a>
    </div>
</div>
</body>
</html>