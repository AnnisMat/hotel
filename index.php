<?php 
session_start();
include 'connection.php'; 

// Fetch Stat Card Metrics
$total_bookings = 0;
$confirmed_count = 0;
$checked_in_count = 0;
$total_revenue = 0;

$stat_sql = "SELECT b.*, r.room_price 
            FROM booking b 
            LEFT JOIN detail_room r ON b.room_id = r.room_id";
$stat_result = $conn->query($stat_sql);

if ($stat_result && $stat_result->num_rows > 0) {
    while ($row = $stat_result->fetch_assoc()) {
        $total_bookings++;
        $st = $row['status'] ?? 'confirmed';
        
        if ($st === 'confirmed') $confirmed_count++;
        if ($st === 'checked_in') $checked_in_count++;
        
        if ($st !== 'cancelled') {
            $checkin = new DateTime($row["checkin"]);
            $checkout = new DateTime($row["checkout"]);
            $interval = $checkin->diff($checkout);
            $days = max(1, $interval->days);
            $room_price = floatval($row["room_price"] ?? 0);
            $total_revenue += ($days * $room_price);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจองห้องพักโรงแรม | Grand Hotel</title>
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

        .main-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px;
            margin-top: 20px;
            margin-bottom: 40px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        }

        /* Clean Stat Cards */
        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px 22px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }
        .stat-label {
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 500;
        }
        .stat-value {
            font-size: 1.55rem;
            font-weight: 700;
            margin-top: 4px;
            letter-spacing: -0.5px;
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        .stat-icon.icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon.icon-green { background: #ecfdf5; color: #059669; }
        .stat-icon.icon-info { background: #f0f9ff; color: #0284c7; }
        .stat-icon.icon-amber { background: #fffbeb; color: #d97706; }

        /* Segmented Control Filter */
        .segmented-filter {
            background-color: #f1f5f9;
            padding: 4px;
            border-radius: 10px;
            display: inline-flex;
            gap: 4px;
            border: 1px solid #e2e8f0;
        }
        .filter-btn {
            border: none;
            background: transparent;
            color: #64748b;
            font-size: 0.84rem;
            font-weight: 500;
            padding: 6px 14px;
            border-radius: 7px;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            white-space: nowrap;
        }
        .filter-btn:hover { color: #0f172a; }
        .filter-btn.active {
            background-color: #ffffff;
            color: #0f172a;
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        }

        /* Dark Header Table */
        .table-custom-wrapper {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .table-dark-header {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }
        .table-dark-header thead th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: 500;
            font-size: 0.86rem;
            padding: 14px 16px;
            text-align: center;
            vertical-align: middle;
            border: none;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .table-dark-header td {
            padding: 16px 14px;
            vertical-align: middle;
            text-align: center;
            font-size: 0.92rem;
            border-bottom: 1px solid #e2e8f0;
            background-color: #ffffff;
        }
        .table-dark-header tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* Status Badges */
        .badge-status {
            font-size: 0.82rem;
            font-weight: 500;
            border-radius: 20px;
            padding: 6px 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        /* Action Buttons */
        .btn-action-edit {
            background-color: #ffc107;
            color: #212529;
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 0.84rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }
        .btn-action-edit:hover {
            background-color: #e0a800;
            color: #212529;
        }
        .btn-action-delete {
            background-color: #dc3545;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 0.84rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }
        .btn-action-delete:hover {
            background-color: #c82333;
            color: #ffffff;
        }

        .date-pill {
            background: #f1f5f9;
            padding: 6px 12px;
            border-radius: 8px;
            display: inline-block;
            font-size: 0.84rem;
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
                        <a class="nav-link-custom active" href="index.php"><i class="fa-solid fa-list-check me-2"></i> รายการการจอง</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="rooms.php"><i class="fa-solid fa-bed me-2"></i> จัดการห้องพัก</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Clean Stat Cards Section -->
        <div class="row g-3 mt-3 mb-1">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">การจองทั้งหมด</div>
                            <div class="stat-value text-dark"><?php echo number_format($total_bookings); ?> <small class="fs-6 text-muted fw-normal">รายการ</small></div>
                        </div>
                        <div class="stat-icon icon-blue"><i class="fa-solid fa-calendar-check"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">ยืนยันการจอง</div>
                            <div class="stat-value text-dark"><?php echo number_format($confirmed_count); ?> <small class="fs-6 text-muted fw-normal">รายการ</small></div>
                        </div>
                        <div class="stat-icon icon-green"><i class="fa-solid fa-circle-check"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">กำลังเข้าพักอยู่</div>
                            <div class="stat-value text-dark"><?php echo number_format($checked_in_count); ?> <small class="fs-6 text-muted fw-normal">ห้อง</small></div>
                        </div>
                        <div class="stat-icon icon-info"><i class="fa-solid fa-key"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">รายได้รวมโดยประมาณ</div>
                            <div class="stat-value text-dark"><?php echo number_format($total_revenue, 0); ?> <small class="fs-6 text-muted fw-normal">฿</small></div>
                        </div>
                        <div class="stat-icon icon-amber"><i class="fa-solid fa-coins"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-card">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1 text-dark"><i class="fa-solid fa-rectangle-list text-primary me-2"></i>รายการการจองห้องพักทั้งหมด</h5>
                    <p class="text-muted small mb-0">ตารางแสดงรายละเอียดการจอง และสถานะห้องพัก</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="add_booking.php" class="btn btn-dark px-3 py-2"><i class="fa-solid fa-plus me-1"></i> เพิ่มการจอง</a>
                    <a href="add_room.php" class="btn btn-success px-3 py-2"><i class="fa-solid fa-plus me-1"></i> เพิ่มห้องพัก</a>
                </div>
            </div>

            <!-- Sleek Segmented Search & Filter Controls -->
            <div class="row g-2 mb-3 align-items-center">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" id="searchInput" class="form-control border-start-0" placeholder="ค้นหาชื่อ, เบอร์โทร หรือรหัสห้อง..." onkeyup="filterTable()">
                    </div>
                </div>
                <div class="col-md-8 text-md-end">
                    <div class="segmented-filter" id="filterGroup">
                        <button type="button" class="filter-btn active" onclick="filterStatus('all', this)"><i class="fa-solid fa-layer-group"></i> ทั้งหมด</button>
                        <button type="button" class="filter-btn" onclick="filterStatus('confirmed', this)"><i class="fa-solid fa-circle-check text-success"></i> ยืนยันแล้ว</button>
                        <button type="button" class="filter-btn" onclick="filterStatus('checked_in', this)"><i class="fa-solid fa-key text-primary"></i> กำลังพักอยู่</button>
                        <button type="button" class="filter-btn" onclick="filterStatus('checked_out', this)"><i class="fa-solid fa-door-closed text-secondary"></i> ออกแล้ว</button>
                        <button type="button" class="filter-btn" onclick="filterStatus('cancelled', this)"><i class="fa-solid fa-circle-xmark text-danger"></i> ยกเลิก</button>
                    </div>
                </div>
            </div>
                
            <div class="table-custom-wrapper">
                <table class="table-dark-header" id="bookingTable">
                    <thead>
                        <tr>
                            <th style="width: 90px;">รหัสจอง</th>
                            <th style="width: 220px;" class="text-start ps-4">ผู้เข้าพัก / เบอร์โทร</th>
                            <th style="width: 140px;">ห้องพัก</th>
                            <th style="width: 240px;">ช่วงเวลาเข้าพัก</th>
                            <th style="width: 140px;">ยอดรวมเงิน</th>
                            <th style="width: 160px;">สถานะ</th>
                            <th style="width: 170px;">การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT b.*, r.room_type, r.room_price 
                                FROM booking b 
                                LEFT JOIN detail_room r ON b.room_id = r.room_id
                                ORDER BY b.id_booking DESC";
                        $result = $conn->query($sql);
                        
                        if ($result && $result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $checkin = new DateTime($row["checkin"]);
                                $checkout = new DateTime($row["checkout"]);
                                $interval = $checkin->diff($checkout);
                                $days = max(1, $interval->days);
                                
                                $room_price = floatval($row["room_price"] ?? 0);
                                $room_type = htmlspecialchars($row["room_type"] ?? 'ทั่วไป');
                                $total_price = $days * $room_price;
                                $booking_id = $row["id_booking"] ?? $row["Id_booking"] ?? '';
                                $fname = $row["fname"] ?? $row["Fname"] ?? '';
                                $lname = $row["lname"] ?? $row["Lname"] ?? '';
                                $tel = $row["tel"] ?? $row["Tel"] ?? '';
                                $status = $row["status"] ?? 'confirmed';

                                switch ($status) {
                                    case 'checked_in':
                                        $status_badge = "<span class='badge-status bg-primary text-white'><i class='fa-solid fa-key'></i> เข้าพักแล้ว</span>";
                                        break;
                                    case 'checked_out':
                                        $status_badge = "<span class='badge-status bg-secondary text-white'><i class='fa-solid fa-door-closed'></i> เช็คเอาต์แล้ว</span>";
                                        break;
                                    case 'cancelled':
                                        $status_badge = "<span class='badge-status bg-danger text-white'><i class='fa-solid fa-circle-xmark'></i> ยกเลิก</span>";
                                        break;
                                    default:
                                        $status_badge = "<span class='badge-status bg-success text-white'><i class='fa-solid fa-circle-check'></i> ยืนยันการจอง</span>";
                                        break;
                                }

                                echo "<tr data-status='" . htmlspecialchars($status) . "'>";
                                echo "<td class='fw-bold text-dark'>#" . htmlspecialchars($booking_id) . "</td>";
                                
                                // Guest Info (Name + Phone)
                                echo "<td class='text-start ps-4'>";
                                echo "<div class='fw-bold text-dark fs-6'>" . htmlspecialchars($fname . " " . $lname) . "</div>";
                                echo "<div class='text-muted small'><i class='fa-solid fa-phone me-1 text-secondary'></i>" . htmlspecialchars($tel) . "</div>";
                                echo "</td>";

                                // Room Info
                                echo "<td><span class='fw-bold text-dark fs-6'>ห้อง " . htmlspecialchars($row["room_id"]) . "</span><br><span class='badge bg-light text-dark border'>" . $room_type . "</span></td>";
                                
                                // Date Pill Info
                                echo "<td>
                                        <div class='date-pill'>
                                            <span class='text-success fw-medium'><i class='fa-regular fa-calendar-check me-1'></i>" . date('d/m/Y', strtotime($row["checkin"])) . "</span>
                                            <span class='text-muted mx-1'>➔</span>
                                            <span class='text-danger fw-medium'><i class='fa-regular fa-calendar-minus me-1'></i>" . date('d/m/Y', strtotime($row["checkout"])) . "</span>
                                            <span class='badge bg-dark text-white ms-1'>" . $days . " คืน</span>
                                        </div>
                                      </td>";
                                
                                // Price Info
                                echo "<td>
                                        <div class='fw-bold text-success fs-6'>" . number_format($total_price, 0) . " ฿</div>
                                        <div class='text-muted small'>(" . number_format($room_price, 0) . " ฿/คืน)</div>
                                      </td>";

                                // Status Badge
                                echo "<td>" . $status_badge . "</td>";
                                
                                // Side-by-Side Action Buttons (Edit & Delete)
                                echo "<td>
                                        <div class='d-inline-flex gap-1'>
                                            <a href='edit_booking.php?id=" . $booking_id . "' class='btn-action-edit' title='แก้ไขข้อมูล'><i class='fa-solid fa-pen-to-square'></i> แก้ไข</a>
                                            <a href='delete_booking.php?id=" . $booking_id . "' class='btn-action-delete' title='ลบข้อมูล' onclick='return confirm(\"ยืนยันการลบข้อมูลการจองนี้?\")'><i class='fa-solid fa-trash-can'></i> ลบ</a>
                                        </div>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='py-5 text-muted'><i class='fa-solid fa-inbox fs-3 mb-2 d-block'></i>ไม่พบข้อมูลการจองห้องพักในขณะนี้</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let activeStatusFilter = 'all';

        function filterStatus(status, btnElement) {
            activeStatusFilter = status;
            const buttons = document.querySelectorAll('#filterGroup .filter-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            btnElement.classList.add('active');
            filterTable();
        }

        function filterTable() {
            const searchVal = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#bookingTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const status = row.getAttribute('data-status') || '';
                
                const matchesSearch = text.includes(searchVal);
                const matchesStatus = (activeStatusFilter === 'all' || status === activeStatusFilter);
                
                if (matchesSearch && matchesStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>