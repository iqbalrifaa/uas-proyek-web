<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Absensi</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="navbar">
  Sistem Absensi
  <a href="dashboard.php">Dashboard</a>
  <a href="absen.php">Absen</a>
  <a href="logout.php">Logout</a>
</div>

<div class="container">
  <div class="card">
    <h3>Form Absensi</h3>
    <form method="post">
      <select name="status" required>
        <option value="">-- Pilih Kehadiran --</option>
        <option value="Hadir">Hadir</option>
        <option value="Izin">Izin</option>
        <option value="Sakit">Sakit</option>
      </select>
      <button class="btn" name="simpan">Simpan Absensi</button>
    </form>
  </div>
</div>

</body>
</html>
