<?php
session_start();
include 'db.php';
if ($_SESSION['role'] !== 'guru') {
  header("Location: login.php");
  exit;
}

$result = $conn->query("SELECT * FROM absensi ORDER BY waktu_upload DESC");

while ($row = $result->fetch_assoc()) {
  echo "<div>";
  echo "<strong>{$row['nama']}</strong><br>";
  echo "<img src='uploads/{$row['foto']}' width='200'><br>";
  echo "Status: {$row['status']}<br>";
  echo "<a href='dashboard_guru.php?id={$row['id']}&aksi=terima'>Terima</a> | ";
  echo "<a href='dashboard_guru.php?id={$row['id']}&aksi=tolak'>Tolak</a>";
  echo "</div><hr>";
}

if (isset($_GET['id']) && isset($_GET['aksi'])) {
  $id = $_GET['id'];
  $aksi = $_GET['aksi'] == 'terima' ? 'diterima' : 'ditolak';
  $conn->query("UPDATE absensi SET status='$aksi' WHERE id=$id");
  header("Location: dashboard_guru.php");
}
?>
<a href="logout.php">Logout</a>
