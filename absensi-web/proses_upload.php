<?php
session_start();
include 'db.php';

$nama = $_POST['nama'];
$foto = $_FILES['foto']['name'];
$tmp  = $_FILES['foto']['tmp_name'];
$folder = 'uploads/' . $foto;

if (move_uploaded_file($tmp, $folder)) {
  $stmt = $conn->prepare("INSERT INTO absensi (nama, foto) VALUES (?, ?)");
  $stmt->bind_param("ss", $nama, $foto);
  $stmt->execute();
  echo "Absensi berhasil dikirim!";
} else {
  echo "Gagal upload foto.";
}
?>
