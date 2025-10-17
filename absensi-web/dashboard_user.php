<?php
session_start();
if ($_SESSION['role'] !== 'user') {
  header("Location: login.php");
  exit;
}
?>

<h2>Form Absensi</h2>
<form action="proses_upload.php" method="post" enctype="multipart/form-data">
  Nama: <input type="text" name="nama" required><br>
  Foto Absensi: <input type="file" name="foto" accept="image/*" required><br>
  <button type="submit">Kirim Absensi</button>
</form>
<a href="logout.php">Logout</a>
