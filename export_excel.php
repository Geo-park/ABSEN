<?php
include 'config.php';

// Nama file yang akan di-download
$filename = "izin_guru_" . date('Y-m-d') . ".csv";

// Header supaya browser mendownload file
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv; charset=utf-8");

// Buat file output
$output = fopen("php://output", "w");

// Tulis header kolom
fputcsv($output, array('ID', 'Nama', 'Kelas', 'Status', 'Alasan', 'Tanggal', 'Created At'));

// Ambil data dari database
$result = $conn->query("SELECT * FROM guru_izin ORDER BY tanggal DESC");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
}

fclose($output);
exit;
?>
