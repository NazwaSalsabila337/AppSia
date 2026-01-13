<?php
session_start();
include_once('../../koneksi.php');

// Fungsi bantu untuk mengamankan input
function safe($conn, $str) {
    return mysqli_real_escape_string($conn, $str);
}

// Jika method POST (insert/update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_akun = safe($koneksi, $_POST['nama_akun']);
    $jenis_akun = safe($koneksi, $_POST['jenis_akun']);
    $tipe_saldo = safe($koneksi, $_POST['tipe_saldo']);

    // INSERT
    if ($_GET['act'] == "insert") {
        $query = "INSERT INTO tbl_akun (nama_akun, jenis_akun, tipe_saldo) VALUES ('$nama_akun', '$jenis_akun', '$tipe_saldo')";
        $exec = mysqli_query($koneksi, $query);

        $_SESSION['pesan'] = $exec ? "Data akun telah ditambahkan" : "Data akun gagal ditambahkan";
        header('Location: ../../dashboard.php?modul=akun');
        exit();

    // UPDATE
    } elseif ($_GET['act'] == "update") {
        $id = safe($koneksi, $_GET['id']);
        $query = "UPDATE tbl_akun SET nama_akun='$nama_akun', jenis_akun='$jenis_akun', tipe_saldo='$tipe_saldo' WHERE akun_id='$id'";
        $exec = mysqli_query($koneksi, $query);

        $_SESSION['pesan'] = $exec ? "Data akun telah diubah" : "Data akun gagal diubah";
        header('Location: ../../dashboard.php?modul=akun');
        exit();
    }

// Jika method GET untuk delete
} elseif ($_GET['act'] == "delete" && isset($_GET['id'])) {
    $id = safe($koneksi, $_GET['id']);
    $query = "DELETE FROM tbl_akun WHERE akun_id='$id'";
    $exec = mysqli_query($koneksi, $query);

    $_SESSION['pesan'] = $exec ? "Data akun telah dihapus" : "Data akun gagal dihapus";
    header('Location: ../../dashboard.php?modul=akun');
    exit();

} else {
    // Jika tidak ada aksi valid
    header('Location: ../../index.php');
    exit();
}
