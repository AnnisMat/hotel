<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มข้อมูลห้องพัก</title>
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
    
    // Process form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $room_type = $_POST['room_type'];
        $room_price = $_POST['room_price'];
        
        $sql = "INSERT INTO detail_room (room_type, room_price) VALUES ('$room_type', '$room_price')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('บันทึกข้อมูลห้องพักสำเร็จ'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('เกิดข้อผิดพลาด: " . $conn->error . "');</script>";
        }
    }
    ?>
    
    <div class="container">
        <div class="row mb-3">
            <div class="col">
                <h2 class="text-center my-4">เพิ่มข้อมูลห้องพัก</h2>
                <a href="index.php" class="btn btn-secondary mb-3">กลับหน้าหลัก</a>
            </div>
        </div>
        
        <form method="post" action="">
            <div class="mb-3">
                <label for="room_type" class="form-label">ประเภทห้องพัก</label>
                <select class="form-select" id="room_type" name="room_type" required>
                    <option value="">เลือกประเภทห้องพัก</option>
                    <option value="Standard">Standard</option>
                    <option value="Deluxe">Deluxe</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="room_price" class="form-label">ราคาห้องพักต่อคืน</label>
                <input type="number" class="form-control" id="room_price" name="room_price" min="0" step="0.01" required>
            </div>
            
            <div class="text-center">
                <button type="submit" class="btn btn-primary">บันทึกข้อมูล</button>
                <button type="reset" class="btn btn-secondary">รีเซ็ต</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>