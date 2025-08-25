<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจองห้องพักโรงแรม</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
    font-family: 'Sarabun', sans-serif;
    background-color: #f5f5f5;
    text-align: center; /* Center all text content */
}
.container {
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    margin-top: 20px;
}
h2 {
    color: #0056b3;
}
.btn-action {
    margin-right: 5px;
}
table {
    text-align: center; /* Center text in tables */
}
/* Keep form labels left-aligned for better readability */
.form-label {
    text-align: left;
    display: block;
}
    </style>
</head>
<body>
    <?php include 'connection.php'; ?>
    
   <div class="container">
    <h2 class="text-center my-4">ระบบจองห้องพักโรงแรม</h2>
    
    <div class="row mb-3">
        <div class="col-6 text-start">
            <a href="add_booking.php" class="btn btn-primary">จองห้องพัก</a>
        </div>
        <div class="col-6 text-end">
            <a href="add_room.php" class="btn btn-success">เพิ่มข้อมูลห้องพัก</a>
        </div>
    </div>
        
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>รหัสการจอง</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>เบอร์โทร</th>
                    <th>รหัสห้องพัก</th>
                    <th>ประเภทห้อง</th>
                    <th>ราคา/คืน</th>
                    <th>วันที่เข้าพัก</th>
                    <th>วันที่ออก</th>
                    <th>จำนวนวัน</th>
                    <th>ราคารวม</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT b.*, r.room_type, r.room_price 
                        FROM booking b 
                        INNER JOIN detail_room r ON b.room_id = r.room_id
                        ORDER BY b.id_booking ASC";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        // คำนวณจำนวนวันที่พัก
                        $checkin = new DateTime($row["checkin"]);
                        $checkout = new DateTime($row["checkout"]);
                        $interval = $checkin->diff($checkout);
                        $days = $interval->format('%a');
                        
                        // คำนวณราคารวม
                        $total_price = $days * $row["room_price"];
                        
                        echo "<tr>";
                        echo "<td>" . $row["Id_booking"] . "</td>";
                        echo "<td>" . $row["Fname"] . " " . $row["Lname"] . "</td>";
                        echo "<td>" . $row["Tel"] . "</td>";
                        echo "<td>" . $row["room_id"] . "</td>";
                        echo "<td>" . $row["room_type"] . "</td>";
                        echo "<td>" . number_format($row["room_price"], 2) . " บาท</td>";
                        echo "<td>" . date('d/m/Y', strtotime($row["checkin"])) . "</td>";
                        echo "<td>" . date('d/m/Y', strtotime($row["checkout"])) . "</td>";
                        echo "<td>" . $days . " วัน</td>";
                        echo "<td>" . number_format($total_price, 2) . " บาท</td>";
                        echo "<td>
                                <a href='edit_booking.php?id=" . $row["Id_booking"] . "' class='btn btn-warning btn-sm btn-action'>แก้ไข</a>
                                <a href='delete_booking.php?id=" . $row["Id_booking"] . "' class='btn btn-danger btn-sm btn-action' onclick='return confirm(\"ยืนยันการลบข้อมูล?\")'>ลบ</a>
                            </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='11' class='text-center'>ไม่พบข้อมูลการจอง</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>