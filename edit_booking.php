<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลการจอง</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #f5f5f5;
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
    </style>
</head>
<body>
    <?php 
    include 'connection.php';
    
    // Check if ID parameter exists
    if (!isset($_GET['id'])) {
        echo "<script>alert('ไม่พบรหัสการจอง'); window.location.href='index.php';</script>";
        exit();
    }
    
    $id = $_GET['id'];
    
    // Process form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $Fname = $_POST['fname'];
        $Lname = $_POST['lname'];
        $Tel = $_POST['tel'];
        $room_id = $_POST['room_id'];
        $checkin = $_POST['checkin'];
        $checkout = $_POST['checkout'];
        
        $sql = "UPDATE booking SET 
                fname = '$Fname', 
                lname = '$Lname', 
                tel = '$Tel', 
                room_id = '$room_id', 
                checkin = '$checkin', 
                checkout = '$checkout' 
                WHERE id_booking = $id";
        
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('อัปเดตข้อมูลสำเร็จ'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('เกิดข้อผิดพลาด: " . $conn->error . "');</script>";
        }
    }
    
    // Get booking data
    $sql = "SELECT * FROM booking WHERE id_booking = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows == 0) {
        echo "<script>alert('ไม่พบข้อมูลการจอง'); window.location.href='index.php';</script>";
        exit();
    }
    
    $booking = $result->fetch_assoc();
    ?>
    
    <div class="container">
        <div class="row mb-3">
            <div class="col">
                <h2 class="text-center my-4">แก้ไขข้อมูลการจองห้องพัก</h2>
                <a href="index.php" class="btn btn-secondary mb-3">กลับหน้าหลัก</a>
            </div>
        </div>
        
        <form method="post" action="">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="fname" class="form-label">ชื่อ</label>
                    <input type="text" class="form-control" id="fname" name="fname" value="<?php echo $booking['Fname']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="lname" class="form-label">นามสกุล</label>
                    <input type="text" class="form-control" id="lname" name="lname" value="<?php echo $booking['Lname']; ?>" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="tel" class="form-label">หมายเลขโทรศัพท์</label>
                <input type="text" class="form-control" id="tel" name="tel" value="<?php echo $booking['Tel']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="room_id" class="form-label">รหัสห้องพัก</label>
                <select class="form-select" id="room_id" name="room_id" required>
                    <?php
                    $sql = "SELECT * FROM detail_room ORDER BY room_id";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $selected = ($row["room_id"] == $booking['room_id']) ? "selected" : "";
                            echo "<option value='" . $row["room_id"] . "' $selected>" . $row["room_id"] . " - " . $row["room_type"] . " (" . number_format($row["room_price"], 2) . " บาท/คืน)</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="checkin" class="form-label">วันที่เข้าพัก</label>
                    <input type="date" class="form-control" id="checkin" name="checkin" value="<?php echo $booking['checkin']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="checkout" class="form-label">วันที่ออกจากห้องพัก</label>
                    <input type="date" class="form-control" id="checkout" name="checkout" value="<?php echo $booking['checkout']; ?>" required>
                </div>
            </div>
            
            <div class="text-center">
                <button type="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
                <a href="index.php" class="btn btn-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>