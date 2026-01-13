<?php
session_start();
include_once('../../koneksi.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $invoice_penjualan = $_POST['invoice_penjualan'];
    $tanggal_penjualan = $_POST['tanggal_penjualan'];
    $barang_id = $_POST['barang_id'];
    $pelanggan_id = $_POST['pelanggan_id'];
    $jumlah_penjualan = $_POST['jumlah_penjualan'];
    $harga_penjualan = $_POST['harga_penjualan'];
    $total_penjualan = $_POST['total_penjualan'];
    $keterangan = $_POST['keterangan'];
    if ($_GET['act'] == "insert") {
        $query = "INSERT INTO tbl_penjualan (invoice_penjualan, tanggal_penjualan, pelanggan_id, total_penjualan, harga_penjualan, keterangan, barang_id, jumlah_penjualan) VALUES ('$invoice_penjualan', '$tanggal_penjualan', '$pelanggan_id', '$total_penjualan', '$harga_penjualan', '$keterangan', '$barang_id', '$jumlah_penjualan')";
        $exec = mysqli_query($koneksi, $query);
        if ($exec) {
            $_SESSION['pesan'] = "Berhasil menambah data penjualan";
            header('location:../../dashboard.php?modul=penjualan');
            exit;
        } else {
            $_SESSION['pesan'] = "Gagal menambahkan data penjualan";
            header('location:../../dashboard.php?modul=penjualan');
            exit();
        }
    } elseif($_GET['act'] == "update"){
        $id = $_GET['id'];
        $query = "UPDATE tbl_penjualan SET invoice_penjualan='$invoice_penjualan', tanggal_penjualan='$tanggal_penjualan', pelanggan_id='$pelanggan_id', total_penjualan='$total_penjualan', harga_penjualan='$harga_penjualan', keterangan='$keterangan', barang_id='$barang_id', jumlah_penjualan='$jumlah_penjualan' WHERE penjualan_id='$id'";
        $exec = mysqli_query($koneksi, $query);
        if($exec){
            $_SESSION['pesan'] = "Data penjualan telah diubah";
            header('location:../../dashboard.php?modul=penjualan');
        }else{
            $_SESSION['error'] = "Data penjualan gagal diubah";
            header('location:../../dashboard.php?modul=penjualan');
        }
    }
}else{
    if($_GET['act'] == "delete"){
        $id = $_GET['id'];
        $query = "DELETE FROM tbl_penjualan WHERE penjualan_id='$id'";
        $exec = mysqli_query($koneksi, $query);
        if($exec){
            $_SESSION['pesan'] = "Data penjualan telah dihapus";
            header('location:../../dashboard.php?modul=penjualan');
        }else{
            $_SESSION['error'] = "Data penjualan gagal dihapus";
            header('location:../../dashboard.php?modul=penjualan');
        }
    }
}
?>
