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

// Delete booking
$sql = "DELETE FROM booking WHERE id_booking = $id";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('ลบข้อมูลการจองสำเร็จ'); window.location.href='index.php';</script>";
} else {
    echo "<script>alert('เกิดข้อผิดพลาดในการลบข้อมูล: " . addslashes($conn->error) . "'); window.location.href='index.php';</script>";
}

$conn->close();
?>