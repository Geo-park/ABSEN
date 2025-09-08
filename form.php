<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "user") {
    header("Location: login.php");
    exit();
}
?>

<?php include 'config.php'; 
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $status = $_POST['status'];
    $alasan = $_POST['alasan'];
    $bertanggung_jawab = $_POST['bertanggung_jawab'];
    $tanggal = $_POST['tanggal'];

    // Upload bukti
    $bukti = "";
    if (!empty($_FILES['bukti']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $bukti = time() . "_" . basename($_FILES['bukti']['name']);
        move_uploaded_file($_FILES['bukti']['tmp_name'], $targetDir . $bukti);
    }

    $sql = "INSERT INTO guru_izin (nama, jabatan, status, alasan, bertanggung_jawab, tanggal, bukti, created_at)
            VALUES ('$nama', '$jabatan', '$status', '$alasan', '$bertanggung_jawab', '$tanggal', '$bukti', NOW())";

    if ($conn->query($sql)) {
        echo "<script>
                alert('✅ Data berhasil disimpan!');
                window.location.href='dashboard.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Gagal menyimpan: ".$conn->error."');
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Izin Guru</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #1e00ff, white);
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: flex-end; /* form tetap di kanan */
      align-items: center;
      min-height: 100vh;
      position: relative;
    }
    /* Judul di kiri */
    .title {
      position: absolute;
      left: 20%;
      top: 40%;
      transform: translateY(-50%);
      font-size: 28px;
      font-weight: bold;
      color: white;
      white-space: nowrap;
      border-right: 3px solid white;
      width: 0;
      overflow: hidden;
      animation: typing 3s steps(30, end) forwards, blink 0.7s infinite;
    }

    @keyframes typing {
      from { width: 0 }
      to { width: 350px } /* panjang efek ketik */
    }
    @keyframes blink {
      0% { border-color: transparent }
      50% { border-color: white }
      100% { border-color: transparent }
    }

    .container {
      width: 95%;
      max-width: 480px;
      background: rgba(255, 255, 255, 0.85); /* transparan */
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
      backdrop-filter: blur(6px);
      margin-right: 40px;
    }
    label { font-weight: 600; display: block; margin-bottom: 5px; color: #333; }
    input, select, textarea, button {
      width: 100%;
      padding: 12px;
      margin-bottom: 18px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 15px;
      transition: all 0.3s ease;
      background: rgba(255,255,255,0.9);
    }
    input:focus, select:focus, textarea:focus {
      border-color: #4caf50;
      outline: none;
      box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
    }
    input#nama { 
        width: 94%; /* kecilin */ 
    } 
    textarea#alasan { 
        width: 94%;
        min-height: 60px; 
    } 
    input#tanggal { 
        width: 94%; 
    } 
    input#bukti {
         width: 94%; 
    }
    button:hover { 
        background: #388e3c; transform: scale(1.02); 
    }
    @media (max-width: 480px) { .container { padding: 20px; border-radius: 10px; } h2 { font-size: 20px; } input, select, textarea, button { font-size: 14px; padding: 10px; width: 100% !important; } }
  </style>
</head>
<body>
  <!-- Tulisan di kiri dengan efek ketik -->
  <div class="title">Form Data Staf/Guru</div>

  <div class="container">
    <form method="POST" enctype="multipart/form-data">
      <label for="nama">Nama</label>
      <input type="text" id="nama" name="nama" required>

      <label for="jabatan">Jabatan</label>
      <select id="jabatan" name="jabatan" required>
        <option value="Staf">Staf</option>
        <option value="Guru">Guru</option>
        <option value="Kepala Sekolah">Kepala Sekolah</option>
      </select>

      <label for="status">Status</label>
      <select id="status" name="status" required>
        <option value="Izin">Izin</option>
        <option value="Izin Telat">Izin Telat</option>
        <option value="Izin Keluar">Izin Keluar Sekolah</option>
        <option value="Cuti">Cuti</option>
        <option value="Sakit">Sakit</option>
      </select>

      <label for="alasan">Alasan</label>
      <textarea id="alasan" name="alasan" required></textarea>

      <label for="bertanggung_jawab">Yang Mengizinkan</label>
      <select id="bertanggung_jawab" name="bertanggung_jawab" required>
        <option value="Kepala Sekolah - Agus Mukti Hattamimi M.Pd.I">Kepala Sekolah - Agus Mukti Hattamimi M.Pd.I</option>
        <option value="Waka Kesiswaan - Furqon S.Pd.I">Waka Kesiswaan - Furqon S.Pd.I</option>
        <option value="Waka Kurikulum - Deby Promono S.Pd">Waka Kurikulum - Deby Promono S.Pd</option>
        <option value="Waka Humas - Retno Nurfalupi S.Pd., Gr">Waka Humas - Retno Nurfalupi S.Pd., Gr</option>
        <option value="Waka SARPAS - Eka Fanti S.Pd">Waka SARPAS - Eka Fanti S.Pd</option>
      </select>

      <label for="tanggal">Tanggal</label>
      <input type="date" id="tanggal" name="tanggal" required>

      <label for="bukti">Bukti</label>
      <input type="file" id="bukti" name="bukti" accept="image/*,.pdf">

      <button type="submit" name="submit" style="background: #4caf50;color: #fff;font-weight: bold;border: none;cursor: pointer;">Simpan</button>
      </form>
        <a href="logout.php">
        <button type="button" 
                style="background:#ff0000;color:#fff;font-weight:bold;border:none;cursor:pointer;padding:12px;border-radius:8px;">
            Keluar
        </button>
        </a>
    </form>
  </div>
</body>
</html>
