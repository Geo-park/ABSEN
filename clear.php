<?php
include 'config.php';

$sql = "TRUNCATE TABLE guru_izin"; // hapus semua data

if ($conn->query($sql)) {
    header("Location: dashboard.php"); // balik ke dashboard
    exit;
} else {
    echo "❌ Error: " . $conn->error;
}
?>
