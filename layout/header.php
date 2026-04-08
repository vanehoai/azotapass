<?php
// Đảm bảo session đã được khởi tạo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống Thi Trắc Nghiệm - Azota Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        /* GIAO DIỆN CHUẨN - GỌN GÀNG - CHUYÊN NGHIỆP */
        body { 
            background-color: #f4f7f6; /* Nền xám nhạt nhẹ nhàng */
            font-family: 'Segoe UI', Arial, sans-serif; 
            color: #333;
        }

        /* Navbar chuẩn màu Azota (Xanh ngọc) */
        .navbar { 
            background-color: #00bfa5 !important; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            padding: 10px 0;
        }
        .navbar-brand { 
            font-weight: 800; 
            letter-spacing: 1px; 
            color: #fff !important;
        }

        /* Thẻ hiển thị tên User */
        .user-info { 
            background: rgba(255,255,255,0.2); 
            padding: 6px 16px; 
            border-radius: 50px; 
            color: #fff;
            font-weight: 500;
        }

        /* Khối Card tiêu chuẩn */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            background-color: #fff;
            margin-bottom: 20px;
        }
        
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #eee;
            border-radius: 12px 12px 0 0 !important;
        }

        /* Tút lại các nút bấm cho gọn */
        .btn {
            border-radius: 8px;
            font-weight: 500;
        }
        
        /* Chỉnh lại list câu hỏi */
        .form-check {
            padding: 12px 12px 12px 35px;
            border-radius: 8px;
            border: 1px solid #eee;
            margin-bottom: 10px;
            background-color: #fafafa;
            transition: all 0.2s;
        }
        .form-check:hover {
            background-color: #f0fdfa; /* Đổi màu xanh siêu nhạt khi trỏ chuột */
            border-color: #00bfa5;
        }
        
        /* Chỉnh lại bảng (Table) */
        .table {
            vertical-align: middle;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/index.php">
            <i class="bi bi-lightning-charge-fill me-2 text-warning"></i> AZOTA CLONE
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a href="/admin/dashboard.php" class="btn btn-warning btn-sm fw-bold me-3 shadow-sm text-dark">
                                <i class="bi bi-shield-lock-fill"></i> QUẢN TRỊ HỆ THỐNG
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item me-3">
                        <span class="user-info d-flex align-items-center">
                            <i class="bi bi-person-circle me-2 fs-5"></i> 
                            Xin chào, <b class="ms-1 me-1"><?php echo $_SESSION['username']; ?></b> 
                            <small>(<?php echo ucfirst($_SESSION['role']); ?>)</small>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a href="/logout.php" class="btn btn-danger btn-sm fw-bold px-3 shadow-sm" onclick="return confirm('Bạn chắc chắn muốn đăng xuất?')">
                            <i class="bi bi-box-arrow-right"></i> Thoát
                        </a>
                    </li>

                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link text-white fw-bold" href="/login.php">Đăng nhập</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm fw-bold ms-2 text-success shadow-sm" href="/register.php">Đăng ký</a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>

<div class="container">