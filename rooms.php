<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการข้อมูลห้องพัก | Grand Hotel</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Prompt', sans-serif; background-color: #f8fafc; color: #0f172a; }
        
        /* Sticky Luxury Navbar */
        .navbar-custom {
            background-color: #0f172a;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .brand-text { font-weight: 700; font-size: 1.15rem; letter-spacing: 1.5px; color: #ffffff; }
        .brand-logo { height: 38px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.3); }
        .nav-link-custom { color: #94a3b8; font-weight: 500; font-size: 0.92rem; padding: 8px 16px !important; border-radius: 8px; transition: all 0.2s ease; text-decoration: none; display: inline-flex; align-items: center; }
        .nav-link-custom:hover { color: #ffffff; background: rgba(255, 255, 255, 0.05); }
        .nav-link-custom.active { color: #ffffff !important; background: rgba(255, 255, 255, 0.1) !important; font-weight: 600; }
        
        .main-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 28px; margin-top: 20px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03); }
        .table-custom-wrapper { border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; }
        .table-dark-header { width: 100%; border-collapse: collapse; margin: 0; }
        .table-dark-header thead th { background-color: #0f172a; color: #ffffff; font-weight: 500; font-size: 0.86rem; padding: 14px 16px; text-align: center; vertical-align: middle; border: none; text-transform: uppercase; letter-spacing: 0.4px; }
        .table-dark-header td { padding: 16px 14px; vertical-align: middle; text-align: center; font-size: 0.92rem; border-bottom: 1px solid #e2e8f0; background-color: #ffffff; }
        .table-dark-header tbody tr:nth-child(even) td { background-color: #f8fafc; }
        .btn-action-delete { background-color: #dc3545; color: #ffffff; border: none; border-radius: 6px; padding: 6px 14px; font-size: 0.84rem; font-weight: 500; display: inline-flex; align-items: center; gap: 5px; text-decoration: none; }
        .btn-action-delete:hover { background-color: #c82333; color: #ffffff; }
    </style>
</head>
<body>
    <?php 
    session_start();
    include 'connection.php';
    
    if (isset($_GET['delete_id'])) {
        $delete_id = intval($_GET['delete_id']);
        
        // 1. Check if room is linked with existing bookings
        $check_bk = "SELECT COUNT(*) as count FROM booking WHERE room_id = $delete_id";
        $check_res = $conn->query($check_bk);
        $bk_row = $check_res->fetch_assoc();
        
        if ($bk_row['count'] > 0) {
            echo "<script>alert('ไม่สามารถลบห้องพักนี้ได้ เนื่องจากมีรายการการจองที่ผูกกับห้องพักหมายเลข $delete_id อยู่ในระบบ'); window.location.href='rooms.php';</script>";
        } else {
            $sql = "DELETE FROM detail_room WHERE room_id = $delete_id";
            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('ลบข้อมูลห้องพักสำเร็จ'); window.location.href='rooms.php';</script>";
            } else {
                echo "<script>alert('เกิดข้อผิดพลาด: " . addslashes($conn->error) . "'); window.location.href='rooms.php';</script>";
            }
        }
    }
    ?>
    
    <!-- Sticky Luxury Modern Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-2 border-bottom border-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center me-4" href="index.php">
                <img src="logo hotel.png" alt="Hotel Logo" class="brand-logo me-2">
                <span class="brand-text">GRAND HOTEL</span>
            </a>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto gap-1">
                    <li class="nav-item"><a class="nav-link-custom" href="index.php"><i class="fa-solid fa-list-check me-2"></i> รายการการจอง</a></li>
                    <li class="nav-item"><a class="nav-link-custom active" href="rooms.php"><i class="fa-solid fa-bed me-2"></i> จัดการห้องพัก</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="main-card">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1 text-dark"><i class="fa-solid fa-bed text-primary me-2"></i>จัดการรายการห้องพัก</h5>
                    <p class="text-muted small mb-0">แสดงรายการประเภทห้องพักและราคาต่อคืนทั้งหมด</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="index.php" class="btn btn-outline-secondary btn-sm px-3"><i class="fa-solid fa-arrow-left me-1"></i> กลับหน้าหลัก</a>
                    <a href="add_room.php" class="btn btn-dark btn-sm px-3"><i class="fa-solid fa-plus me-1"></i> เพิ่มห้องพักใหม่</a>
                </div>
            </div>
            
            <div class="table-custom-wrapper">
                <table class="table-dark-header">
                    <thead>
                        <tr>
                            <th style="width: 120px;">รหัสห้องพัก</th>
                            <th>ประเภทห้องพัก</th>
                            <th style="width: 200px;">ราคาต่อคืน</th>
                            <th style="width: 150px;">การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM detail_room ORDER BY room_id ASC";
                        $result = $conn->query($sql);
                        
                        if ($result && $result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td class='fw-bold text-dark'>#" . $row["room_id"] . "</td>";
                                echo "<td class='fw-semibold text-dark text-start ps-5'><i class='fa-solid fa-door-open me-2 text-primary'></i>" . htmlspecialchars($row["room_type"]) . "</td>";
                                echo "<td class='fw-bold text-success fs-6'>" . number_format($row["room_price"], 0) . " ฿</td>";
                                echo "<td>
                                        <a href='rooms.php?delete_id=" . $row["room_id"] . "' class='btn-action-delete' onclick='return confirm(\"ยืนยันการลบห้องพักนี้?\")'><i class='fa-solid fa-trash-can me-1'></i> ลบห้องพัก</a>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='py-4 text-muted'>ไม่พบข้อมูลห้องพัก</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
