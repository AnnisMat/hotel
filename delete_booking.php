<?php
include 'connection.php';

// Check if ID parameter exists
if (!isset($_GET['id'])) {
    echo "<script>alert('ไม่พบรหัสการจอง'); window.location.href='index.php';</script>";
    exit();
}

$id = $_GET['id'];

// Delete booking
$sql = "DELETE FROM booking WHERE id_booking = $id";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('ลบข้อมูลสำเร็จ'); window.location.href='index.php';</script>";
} else {
    echo "<script>alert('เกิดข้อผิดพลาด: " . $conn->error . "'); window.location.href='index.php';</script>";
}

$conn->close();
?>