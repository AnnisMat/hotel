<?php 
session_start();
include 'connection.php';

// Check if ID parameter exists
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ไม่พบรหัสการจอง'); window.location.href='index.php';</script>";
    exit();
}

$id = intval($_GET['id']);

if ($id <= 0) {
    echo "<script>alert('รหัสการจองไม่ถูกต้อง'); window.location.href='index.php';</script>";
    exit();
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Fname = $conn->real_escape_string(trim($_POST['fname']));
    $Lname = $conn->real_escape_string(trim($_POST['lname']));
    $Tel = $conn->real_escape_string(trim($_POST['tel']));
    $room_id = intval($_POST['room_id']);
    $checkin = $conn->real_escape_string($_POST['checkin']);
    $checkout = $conn->real_escape_string($_POST['checkout']);
    $status = $conn->real_escape_string($_POST['status'] ?? 'confirmed');
    
    if (strtotime($checkout) <= strtotime($checkin)) {
        echo "<script>alert('วันที่ออกจากห้องพักต้องมาหลังวันที่เข้าพัก');</script>";
    } else {
        // Overbooking check excluding current booking ID
        $check_sql = "SELECT * FROM booking 
                      WHERE room_id = '$room_id' 
                      AND id_booking != $id
                      AND (status IS NULL OR status != 'cancelled')
                      AND (checkin < '$checkout' AND checkout > '$checkin')";
        $check_result = $conn->query($check_sql);

        if ($check_result && $check_result->num_rows > 0 && $status != 'cancelled') {
            echo "<script>alert('ห้องพักหมายเลข $room_id ถูกจองแล้วในช่วงเวลาดังกล่าว กรุณาเลือกช่วงเวลาอื่น');</script>";
        } else {
            $sql = "UPDATE booking SET 
                    Fname = '$Fname', 
                    Lname = '$Lname', 
                    Tel = '$Tel', 
                    room_id = '$room_id', 
                    checkin = '$checkin', 
                    checkout = '$checkout',
                    status = '$status'
                    WHERE id_booking = $id";
            
            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('อัปเดตข้อมูลสำเร็จ'); window.location.href='index.php';</script>";
            } else {
                echo "<script>alert('เกิดข้อผิดพลาด: " . addslashes($conn->error) . "');</script>";
            }
        }
    }
}

// Get booking data
$sql = "SELECT * FROM booking WHERE id_booking = $id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    echo "<script>alert('ไม่พบข้อมูลการจอง'); window.location.href='index.php';</script>";
    exit();
}

$booking = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลการจอง | Grand Hotel</title>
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
            max-width: 760px;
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

        /* Visual Status Selection Cards */
        .status-selector-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        .status-option input[type="radio"] {
            display: none;
        }
        .status-card-box {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            border-radius: 10px;
            padding: 12px 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.85rem;
            font-weight: 500;
            color: #64748b;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }
        .status-card-box i {
            font-size: 1.25rem;
        }
        .status-option:hover .status-card-box {
            border-color: #94a3b8;
            color: #0f172a;
        }
        
        /* Selected State Styling */
        .option-confirmed input:checked + .status-card-box {
            background-color: #ecfdf5;
            border-color: #10b981;
            color: #047857;
            font-weight: 600;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
        }
        .option-checked-in input:checked + .status-card-box {
            background-color: #eff6ff;
            border-color: #3b82f6;
            color: #1d4ed8;
            font-weight: 600;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }
        .option-checked-out input:checked + .status-card-box {
            background-color: #f8fafc;
            border-color: #64748b;
            color: #334155;
            font-weight: 600;
            box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.15);
        }
        .option-cancelled input:checked + .status-card-box {
            background-color: #fef2f2;
            border-color: #ef4444;
            color: #b91c1c;
            font-weight: 600;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
        }

        @media (max-width: 576px) {
            .status-selector-grid {
                grid-template-columns: repeat(2, 1fr);
            }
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link-custom" href="index.php"><i class="fa-solid fa-list-check me-2"></i> รายการการจอง</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="rooms.php"><i class="fa-solid fa-bed me-2"></i> จัดการห้องพัก</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-card">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1 text-dark"><i class="fa-solid fa-pen-to-square text-warning me-2"></i>แก้ไขข้อมูลการจองห้องพัก (#<?php echo $id; ?>)</h5>
                    <p class="text-muted small mb-0">ปรับปรุงข้อมูลการจอง ปรับเปลี่ยนห้องพัก หรือเปลี่ยนสถานะ</p>
                </div>
                <a href="index.php" class="btn btn-outline-secondary btn-sm px-3"><i class="fa-solid fa-arrow-left me-1"></i> กลับหน้าหลัก</a>
            </div>
            
            <form method="post" action="">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="fname" class="form-label"><i class="fa-solid fa-user text-muted me-1"></i> ชื่อผู้เข้าพัก</label>
                        <input type="text" class="form-control" id="fname" name="fname" value="<?php echo htmlspecialchars($booking['Fname'] ?? $booking['fname'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="lname" class="form-label"><i class="fa-solid fa-user text-muted me-1"></i> นามสกุล</label>
                        <input type="text" class="form-control" id="lname" name="lname" value="<?php echo htmlspecialchars($booking['Lname'] ?? $booking['lname'] ?? ''); ?>" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="tel" class="form-label"><i class="fa-solid fa-phone text-muted me-1"></i> หมายเลขโทรศัพท์</label>
                    <input type="tel" class="form-control" id="tel" name="tel" value="<?php echo htmlspecialchars($booking['Tel'] ?? $booking['tel'] ?? ''); ?>" required pattern="[0-9]{9,10}">
                </div>
                
                <div class="mb-3">
                    <label for="room_id" class="form-label"><i class="fa-solid fa-bed text-muted me-1"></i> รหัสห้องพัก</label>
                    <select class="form-select" id="room_id" name="room_id" required>
                        <?php
                        $sql = "SELECT * FROM detail_room ORDER BY room_id";
                        $result = $conn->query($sql);
                        
                        if ($result && $result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $selected = ($row["room_id"] == $booking['room_id']) ? "selected" : "";
                                echo "<option value='" . $row["room_id"] . "' $selected>ห้อง " . $row["room_id"] . " - " . htmlspecialchars($row["room_type"]) . " (" . number_format($row["room_price"], 0) . " บาท/คืน)</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="checkin" class="form-label"><i class="fa-regular fa-calendar-check text-success me-1"></i> วันที่เข้าพัก (Check-in)</label>
                        <input type="date" class="form-control" id="checkin" name="checkin" value="<?php echo $booking['checkin']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="checkout" class="form-label"><i class="fa-regular fa-calendar-minus text-danger me-1"></i> วันที่ออกจากห้องพัก (Check-out)</label>
                        <input type="date" class="form-control" id="checkout" name="checkout" value="<?php echo $booking['checkout']; ?>" required>
                    </div>
                </div>

                <!-- Modern Interactive Status Cards Selector -->
                <div class="mb-4">
                    <label class="form-label mb-2"><i class="fa-solid fa-list-check text-muted me-1"></i> สถานะการจอง</label>
                    <?php $current_status = $booking['status'] ?? 'confirmed'; ?>
                    <div class="status-selector-grid">
                        <label class="status-option option-confirmed">
                            <input type="radio" name="status" value="confirmed" <?php echo ($current_status == 'confirmed') ? 'checked' : ''; ?>>
                            <div class="status-card-box">
                                <i class="fa-solid fa-circle-check text-success"></i>
                                <span>ยืนยันการจอง</span>
                            </div>
                        </label>
                        <label class="status-option option-checked-in">
                            <input type="radio" name="status" value="checked_in" <?php echo ($current_status == 'checked_in') ? 'checked' : ''; ?>>
                            <div class="status-card-box">
                                <i class="fa-solid fa-key text-primary"></i>
                                <span>เข้าพักแล้ว</span>
                            </div>
                        </label>
                        <label class="status-option option-checked-out">
                            <input type="radio" name="status" value="checked_out" <?php echo ($current_status == 'checked_out') ? 'checked' : ''; ?>>
                            <div class="status-card-box">
                                <i class="fa-solid fa-door-closed text-secondary"></i>
                                <span>เช็คเอาต์แล้ว</span>
                            </div>
                        </label>
                        <label class="status-option option-cancelled">
                            <input type="radio" name="status" value="cancelled" <?php echo ($current_status == 'cancelled') ? 'checked' : ''; ?>>
                            <div class="status-card-box">
                                <i class="fa-solid fa-circle-xmark text-danger"></i>
                                <span>ยกเลิกการจอง</span>
                            </div>
                        </label>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="index.php" class="btn btn-light border px-4">ยกเลิก</a>
                    <button type="submit" class="btn btn-warning px-4"><i class="fa-solid fa-floppy-disk me-1"></i> บันทึกการแก้ไข</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>