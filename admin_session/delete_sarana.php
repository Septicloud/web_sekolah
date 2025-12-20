<?php
// delete.php
include 'koneksi.php';
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }

include 'csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_require();
  $id = intval($_POST['id']);
  // ambil nama file
  $stmt = mysqli_prepare($koneksi, "SELECT file_foto FROM sarana_prasarana WHERE id = ?");
  mysqli_stmt_bind_param($stmt, "i", $id);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_bind_result($stmt, $file);
  mysqli_stmt_fetch($stmt);
  mysqli_stmt_close($stmt);

  if ($file) {
    $path = 'uploads/' . $file;
    if (file_exists($path)) unlink($path);
  }

  $stmt = mysqli_prepare($koneksi, "DELETE FROM sarana_prasarana WHERE id = ?");
  mysqli_stmt_bind_param($stmt, "i", $id);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);

  header("Location: sarana_prasarana.php");
  exit;
}
header("Location: sarana_prasarana.php");