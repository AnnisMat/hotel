<?php
session_start();
include 'connection.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // Check admin credentials
    if ($username === 'admin' && $password === '123456') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = 'ผู้ดูแลระบบ';
        header("Location: index.php");
        exit();
    } else {
        $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบผู้ดูแลระบบ | Grand Hotel</title>
    <!-- Google Fonts & Font Awesome & Bootstrap 5 -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 36px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
        }
        .form-control {
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
        }
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <img src="logo hotel.png" alt="Hotel Logo" height="48" class="rounded mb-2">
            <h4 class="fw-bold text-dark mb-1">เข้าสู่ระบบ Admin</h4>
            <p class="text-muted small mb-0">ระบบบริหารจัดการโรงแรม Grand Hotel</p>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 fs-6"><i class="fa-solid fa-circle-exclamation me-1"></i> <?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="post" action="">
            <div class="mb-3">
                <label for="username" class="form-label text-secondary small fw-medium"><i class="fa-solid fa-user me-1"></i> ชื่อผู้ใช้ (Username)</label>
                <input type="text" class="form-control" id="username" name="username" required placeholder="admin">
            </div>
            
            <div class="mb-4">
                <label for="password" class="form-label text-secondary small fw-medium"><i class="fa-solid fa-lock me-1"></i> รหัสผ่าน (Password)</label>
                <input type="password" class="form-control" id="password" name="password" required placeholder="123456">
            </div>
            
            <button type="submit" class="btn btn-primary w-100 mb-2 py-2 fw-medium"><i class="fa-solid fa-right-to-bracket me-1"></i> เข้าสู่ระบบ</button>
            <a href="index.php" class="btn btn-light border w-100 py-2 fw-medium">กลับหน้าหลัก</a>
        </form>
    </div>
</body>
</html>
