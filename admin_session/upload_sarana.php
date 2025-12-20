<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';
include 'csrf.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    csrf_require();
    $nama_sarana = mysqli_real_escape_string($koneksi, $_POST['nama_sarana']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    
    // Validasi file
    if (!isset($_FILES['file_foto']) || $_FILES['file_foto']['error'] !== UPLOAD_ERR_OK) {
        header("Location: sarana_prasarana.php?error=upload_failed");
        exit;
    }
    
    $file = $_FILES['file_foto'];
    $file_name = $file['name'];
    $file_tmp = $file['tmp_name'];
    $file_size = $file['size'];
    $file_type = $file['type'];
    
    // Validasi tipe file
    $allowed_types = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif');
    if (!in_array($file_type, $allowed_types)) {
        header("Location: sarana_prasarana.php?error=invalid_file");
        exit;
    }
    
    // Validasi ukuran file (max 5MB)
    $max_size = 7 * 1024 * 1024; // 5MB in bytes
    if ($file_size > $max_size) {
        header("Location: sarana_prasarana.php?error=invalid_file");
        exit;
    }
    
    // Validasi ekstensi file
    $allowed_extensions = array('jpg', 'jpeg', 'png');
    $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    if (!in_array($file_extension, $allowed_extensions)) {
        header("Location: sarana_prasarana.php?error=invalid_file");
        exit;
    }
    
    // Generate nama file unik
    $new_file_name = time() . '_' . uniqid() . '.' . $file_extension;
    
    // Folder upload
    $upload_dir = 'uploads/sarana_prasarana/';
    
    // Buat folder jika belum ada
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $target_file = $upload_dir . $new_file_name;
    
    // Upload file
    if (move_uploaded_file($file_tmp, $target_file)) {
        
        // Simpan ke database
        $stmt = mysqli_prepare($koneksi, "INSERT INTO sarana_prasarana (nama_sarana, deskripsi, file_foto) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $nama_sarana, $deskripsi, $new_file_name);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: sarana_prasarana.php?success=added");
            exit;
        } else {
            mysqli_stmt_close($stmt);
            // Hapus file jika gagal insert ke database
            unlink($target_file);
            header("Location: sarana_prasarana.php?error=upload_failed");
            exit;
        }
    } else {
        header("Location: sarana_prasarana.php?error=upload_failed");
        exit;
    }
} else {
    header("Location: sarana_prasarana.php");
    exit;
}

?>