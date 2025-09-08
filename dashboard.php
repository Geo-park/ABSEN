<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
    exit();
}
include 'config.php';

// Ambil data guru beserta hitungan total izin/sakit per guru
$result = $conn->query("
    SELECT g.*, 
           COUNT(*) OVER(PARTITION BY g.nama) AS total_izin
    FROM guru_izin g
    ORDER BY g.tanggal DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Izin/Sakit Guru</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<style>
body { font-family: Arial, sans-serif; background:#f0f2f5; margin:0; padding:20px;}
.container { max-width:1200px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
h2 { text-align:center; margin-bottom:20px;}
.buttons { text-align:center; margin-bottom:15px;}
a.button { display:inline-block; margin:5px; padding:8px 15px; background:#4CAF50; color:#fff; text-decoration:none; border-radius:5px; transition:0.3s; }
a.button:hover { background:#45a049; transform:translateY(-2px);}
table.dataTable tbody tr:hover { background:#d1f0d1;}
</style>
</head>
<body>

<div class="container">
<h2>Dashboard Izin / Sakit Guru</h2>
<div class="buttons">
    <a href="form.php" class="button">➕ Tambah Data</a>
    <a href="export_json.php" class="button">⬇️ Export JSON</a>
    <a href="export_excel.php" class="button" style="background:#2196F3;">⬇️ Export Excel</a>
    <a href="clear.php" class="button" style="background:#f44336;" onclick="return confirm('Yakin ingin menghapus semua data?');">🗑️ Clear All</a>
    <a href="logout.php" class="button" style="background:red;">Logout</a>
</div>

<table id="guruTable" class="display" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Status</th>
            <th>Alasan</th>
            <th>Yang Mengizinkan</th>
            <th>Tanggal</th>
            <th>Bukti</th>
            <th>Total Izin/Sakit</th>
            <th>Created At</th>
        </tr>
    </thead>
    <tbody>
    <?php if($result && $result->num_rows>0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['jabatan']; ?></td>
            <td><?= $row['status']; ?></td>
            <td><?= $row['alasan']; ?></td>
            <td><?= $row['bertanggung_jawab']; ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td>
                <?php if(!empty($row['bukti'])): ?>
                    <a href="uploads/<?= $row['bukti']; ?>" target="_blank">Lihat / Download</a>
                <?php else: ?>
                    Tidak ada
                <?php endif; ?>
            </td>
            <td><?= $row['total_izin']; ?></td>
            <td><?= $row['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
    <?php endif; ?>
    </tbody>
</table>
</div>

<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    $('#guruTable').DataTable({
        responsive:true,
        pageLength:10,
        order:[[6,'desc']] // Urut berdasarkan tanggal terbaru
    });
});
</script>
</body>
</html>
