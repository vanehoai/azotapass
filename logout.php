<?php
session_start(); // Phải gọi session_start mới xóa được

// 1. Xóa toàn bộ biến trong session
$_SESSION = array();

// 2. Nếu có dùng Cookie session thì xóa luôn (tùy chọn nhưng nên làm)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Hủy session trên máy chủ
session_destroy();

// 4. Đẩy người dùng về trang đăng nhập
header("Location: login.php");
exit();
?>