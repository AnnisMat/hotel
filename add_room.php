<?php 
session_start();
include 'connection.php';

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_type = $conn->real_escape_string(trim($_POST['room_type']));
    $room_price = floatval($_POST['room_price']);
    
    if ($room_price <= 0) {
        echo "<script>alert('กรุณาระบุราคาห้องพักที่ถูกต้อง (ต้องมากกว่า 0 บาท)');</script>";
    } else {
        $sql = "INSERT INTO detail_room (room_type, room_price) VALUES ('$room_type', '$room_price')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('บันทึกข้อมูลห้องพักสำเร็จ'); window.location.href='rooms.php';</script>";
        } else {
            echo "<script>alert('เกิดข้อผิดพลาด: " . addslashes($conn->error) . "');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มข้อมูลห้องพัก | Grand Hotel</title>
    <!-- Google Fonts & Font Awesome & Bootstrap 5 -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        /* Sticky Luxury Navbar */
        .navbar-custom {
            background-color: #0f172a;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .brand-text {
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: 1.5px;
            color: #ffffff;
        }
        .brand-logo {
            height: 38px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .nav-link-custom {
            color: #94a3b8;
            font-weight: 500;
            font-size: 0.92rem;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .nav-link-custom:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
        }
        .nav-link-custom.active {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.1) !important;
            font-weight: 600;
        }

        .form-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 32px;
            margin-top: 30px;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        }
        .form-label {
            font-weight: 500;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-control, .form-select {
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
        }
        .form-control:focus, .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
    </style>
</head>
<body>

    <!-- Sticky Luxury Modern Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-2 border-bottom border-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center me-4" href="index.php">
                <img src="logo hotel.png" alt="Hotel Logo" class="brand-logo me-2">
                <span class="brand-text">GRAND HOTEL</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link-custom" href="index.php"><i class="fa-solid fa-list-check me-2"></i> รายการการจอง</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom active" href="rooms.php"><i class="fa-solid fa-bed me-2"></i> จัดการห้องพัก</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-card">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1 text-dark"><i class="fa-solid fa-plus-circle text-success me-2"></i>เพิ่มข้อมูลห้องพักใหม่</h5>
                    <p class="text-muted small mb-0">ระบุประเภทห้องพักและกำหนดราคาต่อคืน</p>
                </div>
                <a href="rooms.php" class="btn btn-outline-secondary btn-sm px-3"><i class="fa-solid fa-arrow-left me-1"></i> รายการห้องพัก</a>
            </div>
            
            <form method="post" action="">
                <div class="mb-3">
                    <label for="room_type" class="form-label"><i class="fa-solid fa-door-open text-muted me-1"></i> ประเภทห้องพัก</label>
                    <select class="form-select" id="room_type" name="room_type" required>
                        <option value="">-- เลือกประเภทห้องพัก --</option>
                        <option value="Standard">Standard</option>
                        <option value="Superior">Superior</option>
                        <option value="Deluxe">Deluxe</option>
                        <option value="Suite">Suite</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label for="room_price" class="form-label"><i class="fa-solid fa-money-bill-wave text-muted me-1"></i> ราคาห้องพักต่อคืน (บาท)</label>
                    <input type="number" class="form-control" id="room_price" name="room_price" min="1" step="1" placeholder="ตัวอย่าง 1200" required>
                </div>
                
                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="rooms.php" class="btn btn-light border px-4">ยกเลิก</a>
                    <button type="submit" class="btn btn-success px-4"><i class="fa-solid fa-floppy-disk me-1"></i> บันทึกห้องพัก</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>