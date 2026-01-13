<?php
session_start();
include_once '../../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Bersihkan input dari user
    $invoice_pembayaran = mysqli_real_escape_string($koneksi, $_POST['invoice_pembayaran']);
    $tanggal_pembayaran        = mysqli_real_escape_string($koneksi, $_POST['tanggal_pembayaran']);
    $total_pembayaran       = mysqli_real_escape_string($koneksi, $_POST['total_pembayaran']);
    $keterangan         = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    // Aksi INSERT
    if (isset($_GET['act']) && $_GET['act'] == 'insert') {
        $query = "INSERT INTO tbl_pembayaran (invoice_pembayaran, tanggal_pembayaran, total_pembayaran, keterangan) 
                  VALUES ('$invoice_pembayaran', '$tanggal_pembayaran', '$total_pembayaran', '$keterangan')";

        $exec = mysqli_query($koneksi, $query);

        if ($exec) {
            $_SESSION['pesan'] = "✅ Data pembayaran berhasil ditambahkan.";
        } else {
            $_SESSION['pesan'] = "❌ Gagal menambahkan data pembayaran: " . mysqli_error($koneksi);
        }

        // Redirect kembali ke halaman utama
        header('Location: ../../dashboard.php?modul=pembayaran');
        exit();
    }

    // Aksi UPDATE
    if (isset($_GET['act']) && $_GET['act'] == 'update') {
        $id = $_GET['id'];

        $query = "UPDATE tbl_pembayaran SET 
                    invoice_pembayaran = '$invoice_pembayaran',
                    tanggal_pembayaran = '$tanggal_pembayaran',
                    total_pembayaran = '$total_pembayaran',
                    keterangan = '$keterangan'
                  WHERE pembayaran_id = '$id'";

        $exec = mysqli_query($koneksi, $query);

        if ($exec) {
            $_SESSION['pesan'] = "✅ Data pembayaran berhasil diperbarui.";
        } else {
            $_SESSION['pesan'] = "❌ Gagal memperbarui data pembayaran: " . mysqli_error($koneksi);
        }

        header('Location: ../../dashboard.php?modul=pembayaran');
        exit();
    }
}

// Aksi DELETE
if (isset($_GET['act']) && $_GET['act'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM tbl_pembayaran WHERE pembayaran_id = '$id'";
    $exec  = mysqli_query($koneksi, $query);

    if ($exec) {
        $_SESSION['pesan'] = "🗑️ Data pembayaran berhasil dihapus.";
    } else {
        $_SESSION['pesan'] = "❌ Gagal menghapus data pembayaran: " . mysqli_error($koneksi);
    }

    header('Location: ../../dashboard.php?modul=pembayaran');
    exit();
}
?>
