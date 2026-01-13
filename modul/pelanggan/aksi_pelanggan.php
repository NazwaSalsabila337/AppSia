<?php
session_start();
include_once '../../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Bersihkan input dari user
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $alamat        = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon       = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $email         = mysqli_real_escape_string($koneksi, $_POST['email']);

    // Aksi INSERT
    if (isset($_GET['act']) && $_GET['act'] == 'insert') {
        $query = "INSERT INTO tbl_pelanggan (nama_pelanggan, alamat, telepon, email) 
                  VALUES ('$nama_pelanggan', '$alamat', '$telepon', '$email')";

        $exec = mysqli_query($koneksi, $query);

        if ($exec) {
            $_SESSION['pesan'] = "✅ Data supplier berhasil ditambahkan.";
        } else {
            $_SESSION['pesan'] = "❌ Gagal menambahkan data supplier: " . mysqli_error($koneksi);
        }

        // Redirect kembali ke halaman utama
        header('Location: ../../dashboard.php?modul=pelanggan');
        exit();
    }
}
 // Aksi UPDATE
 if (isset($_GET['act']) && $_GET['act'] == 'update') {
    $id = $_GET['id'];

    $query = "UPDATE tbl_pelanggan SET 
                nama_pelanggan = '$nama_pelanggan',
                alamat = '$alamat',
                telepon = '$telepon',
                email = '$email'
              WHERE pelanggan_id = '$id'";

    $exec = mysqli_query($koneksi, $query);

    if ($exec) {
        $_SESSION['pesan'] = "✅ Data supplier berhasil diperbarui.";
    } else {
        $_SESSION['pesan'] = "❌ Gagal memperbarui data supplier: " . mysqli_error($koneksi);
    }

    header('Location: ../../dashboard.php?modul=pelanggan');
    exit();
}

// Aksi DELETE
if (isset($_GET['act']) && $_GET['act'] == 'delete' && isset($_GET['id'])) {
$id = $_GET['id'];

$query = "DELETE FROM tbl_pelanggan WHERE pelanggan_id = '$id'";
$exec  = mysqli_query($koneksi, $query);

if ($exec) {
    $_SESSION['pesan'] = "🗑️ Data supplier berhasil dihapus.";
} else {
    $_SESSION['pesan'] = "❌ Gagal menghapus data supplier: " . mysqli_error($koneksi);
}

header('Location: ../../dashboard.php?modul=pelanggan');
exit();
}
?>
