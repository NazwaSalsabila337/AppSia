<?php
include_once "../../koneksi.php";
session_start();
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if($_GET['act'] == "insert"){
        $invoice_pembelian = $_POST['invoice_pembelian'];
        $tanggal_pembelian = $_POST['tanggal_pembelian'];
        $supplier_id = $_POST['supplier_id'];
        $jumlah_pembelian = $_POST['jumlah_pembelian'];
        $harga_pembelian = $_POST['harga_pembelian'];
        $total_pembelian = $_POST['total_pembelian'];
        $keterangan = $_POST['keterangan'];
        $query = "INSERT INTO tbl_pembelian (invoice_pembelian, tanggal_pembelian, supplier_id, jumlah_pembelian, harga_pembelian, total_pembelian, keterangan) VALUES ('$invoice_pembelian','$tanggal_pembelian','$supplier_id','$jumlah_pembelian','$harga_pembelian','$total_pembelian','$keterangan')";
        $exec = mysqli_query($koneksi, $query);
        if($exec){
            $_SESSION['pesan'] = "Data pembelian telah ditambahkan";
            header('location:../../dashboard.php?modul=pembelian');
        }else{
            $_SESSION['error'] = "Data pembelian gagal ditambahkan";
            header('location:../../dashboard.php?modul=pembelian');
        }
    }elseif($_GET['act'] == "update"){
        $id = $_GET['id'];
        $invoice_pembelian = $_POST['invoice_pembelian'];
        $tanggal_pembelian = $_POST['tanggal_pembelian'];
        $supplier_id = $_POST['supplier_id'];
        $jumlah_pembelian = $_POST['jumlah_pembelian'];
        $harga_pembelian = $_POST['harga_pembelian'];
        $total_pembelian = $_POST['total_pembelian'];
        $keterangan = $_POST['keterangan'];
        $query = "UPDATE tbl_pembelian SET invoice_pembelian='$invoice_pembelian', tanggal_pembelian='$tanggal_pembelian', supplier_id='$supplier_id', jumlah_pembelian='$jumlah_pembelian', harga_pembelian='$harga_pembelian', total_pembelian='$total_pembelian', keterangan='$keterangan' WHERE pembelian_id='$id'";
        $exec = mysqli_query($koneksi, $query);
        if($exec){
            $_SESSION['pesan'] = "Data pembelian telah diubah";
            header('location:../../dashboard.php?modul=pembelian');
        }else{
            $_SESSION['error'] = "Data pembelian gagal diubah";
            header('location:../../dashboard.php?modul=pembelian');
        }
    }
}else{
    if($_GET['act'] == "delete"){
        $id = $_GET['id'];
        $query = "DELETE FROM tbl_pembelian WHERE pembelian_id='$id'";
        $exec = mysqli_query($koneksi, $query);
        if($exec){
            $_SESSION['pesan'] = "Data pembelian telah dihapus";
            header('location:../../dashboard.php?modul=pembelian');
        }else{
            $_SESSION['error'] = "Data pembelian gagal dihapus";
            header('location:../../dashboard.php?modul=pembelian');
        }
    }
}
?>