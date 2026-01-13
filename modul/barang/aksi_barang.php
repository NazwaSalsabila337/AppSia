<?php
session_start();
include_once '../../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Bersihkan input dari user
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga_beli        = mysqli_real_escape_string($koneksi, $_POST['harga_beli']);
    $harga_jual       = mysqli_real_escape_string($koneksi, $_POST['harga_jual']);
    $stok         = mysqli_real_escape_string($koneksi, $_POST['stok']);

    // Aksi INSERT
    if (isset($_GET['act']) && $_GET['act'] == 'insert') {
        $query = "INSERT INTO tbl_barang (nama_barang, harga_beli, harga_jual, stok) 
                  VALUES ('$nama_barang', '$harga_beli', '$harga_jual', '$stok')";

        $exec = mysqli_query($koneksi, $query);

        if ($exec) {
            $_SESSION['pesan'] = "✅ Data supplier berhasil ditambahkan.";
        } else {
            $_SESSION['pesan'] = "❌ Gagal menambahkan data supplier: " . mysqli_error($koneksi);
        }

        // Redirect kembali ke halaman utama
        header('Location: ../../dashboard.php?modul=barang');
        exit();
    }
}
 // Aksi UPDATE
 if (isset($_GET['act']) && $_GET['act'] == 'update') {
    $id = $_GET['id'];

    $query = "UPDATE tbl_barang SET 
                nama_barang = '$nama_barang',
                harga_beli = '$harga_beli',
                harga_jual = '$harga_jual',
                stok = '$stok'
              WHERE barang_id = '$id'";

    $exec = mysqli_query($koneksi, $query);

    if ($exec) {
        $_SESSION['pesan'] = "✅ Data supplier berhasil diperbarui.";
    } else {
        $_SESSION['pesan'] = "❌ Gagal memperbarui data supplier: " . mysqli_error($koneksi);
    }

    header('Location: ../../dashboard.php?modul=barang');
    exit();
}

// Aksi DELETE
if (isset($_GET['act']) && $_GET['act'] == 'delete' && isset($_GET['id'])) {
$id = $_GET['id'];

$query = "DELETE FROM tbl_barang WHERE barang_id = '$id'";
$exec  = mysqli_query($koneksi, $query);

if ($exec) {
    $_SESSION['pesan'] = "🗑️ Data supplier berhasil dihapus.";
} else {
    $_SESSION['pesan'] = "❌ Gagal menghapus data supplier: " . mysqli_error($koneksi);
}

header('Location: ../../dashboard.php?modul=barang');
exit();
}
?>
