<?php
session_start();
include_once('../../koneksi.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $invoice = $_POST['invoice'];
    $jenis_invoice = $_POST['jenis_invoice'];
    $tanggal_jurnal = $_POST['tanggal_jurnal'];
    $nama_akun = $_POST['akun_id'];
    $nominal = $_POST['nominal'];
    $type = $_POST['type'];
    $keterangan = $_POST['keterangan'];
    if($_GET['act'] == 'insert'){
        $column = '';
        $value = '';

        switch ($jenis_invoice) {
            case 'pembelian':
                $column = 'pembelian_id';
                break;
            case 'pembayaran':
                $column = 'pembayaran_id';
                break;
            case 'penjualan':
                $column = 'penjualan_id';
                break;
            default:
                $column = '';
                break;
        }

        if (!empty($column)) {
            $query = "INSERT INTO tbl_jurnal (akun_id, $column, tanggal_jurnal, keterangan, debit_total, kredit_total) VALUES ('$nama_akun', '$invoice', '$tanggal_jurnal', '$keterangan', " . ($type == 'debit' ? $nominal : 0) . ", " . ($type == 'kredit' ? $nominal : 0) . ")";
            $exec = mysqli_query($koneksi, $query);

            if ($exec) {
                $_SESSION['pesan'] = "Data jurnal telah ditambahkan";
                header('location:../../dashboard.php?modul=jurnal');
            } else {
                $_SESSION['error'] = "Gagal menambahkan data jurnal";
                header('location:../../dashboard.php?modul=jurnal');
            }
        } else {
            $_SESSION['error'] = "Jenis invoice tidak valid";
            header('location:../../dashboard.php?modul=jurnal');
        }
    }
    if ($_GET['act'] == 'update') {
        // Ambil data dari form (pastikan sesuai dengan name di HTML)
        $nama_akun     = $_POST['akun_id'] ?? '';
        $tanggal       = $_POST['tanggal_jurnal'] ?? '';
        $keterangan    = $_POST['keterangan'] ?? '';
        $invoice       = $_POST['invoice2'] ?? ''; // sesuai dengan name="invoice2"
        $type          = $_POST['type'] ?? '';
        $nominal       = $_POST['nominal'] ?? '';
        $jenis_invoice = $_POST['jenis_invoice'] ?? '';
    
        $id = $_GET['id'];
    
        // Validasi dasar
        if (empty($tanggal) || empty($nama_akun) || empty($invoice)) {
            $_SESSION['error'] = "Data tidak lengkap, pastikan semua kolom terisi.";
            header('location:../../dashboard.php?modul=jurnal');
            exit;
        }
    
        // Tentukan nama kolom invoice berdasarkan jenis_invoice
        $column = '';
        switch ($jenis_invoice) {
            case 'pembelian':
                $column = 'pembelian_id';
                break;
            case 'pembayaran':
                $column = 'pembayaran_id';
                break;
            case 'penjualan':
                $column = 'penjualan_id';
                break;
        }
    
        if (!empty($column)) {
            // Siapkan field debit/kredit
            $debit  = ($type == 'debit') ? $nominal : 0;
            $kredit = ($type == 'kredit') ? $nominal : 0;
    
            // Query update
            $query = "UPDATE tbl_jurnal 
                      SET akun_id = '$nama_akun', 
                          tanggal_jurnal = '$tanggal', 
                          keterangan = '$keterangan', 
                          $column = '$invoice',
                          debit_total = '$debit', 
                          kredit_total = '$kredit' 
                      WHERE jurnal_id = '$id'";
    
            $exec = mysqli_query($koneksi, $query);
    
            if ($exec) {
                $_SESSION['pesan'] = "Data jurnal telah diperbarui";
            } else {
                $_SESSION['error'] = "Gagal memperbarui data jurnal: " . mysqli_error($koneksi);
            }
            header('location:../../dashboard.php?modul=jurnal');
        } else {
            $_SESSION['error'] = "Jenis invoice tidak valid";
            header('location:../../dashboard.php?modul=jurnal');
        }
    }else{
    if($_GET['act'] == 'delete'){
        $id = $_GET['id'];
        $query = "DELETE FROM tbl_jurnal WHERE jurnal_id = '$id'";
        $exec = mysqli_query($koneksi, $query);
        
        if ($exec) {
            $_SESSION['pesan'] = "Data jurnal telah dihapus";
            header('location:../../dashboard.php?modul=jurnal');
        } else {
            $_SESSION['error'] = "Gagal menghapus data jurnal";
            header('location:../../dashboard.php?modul=jurnal');
        }
    }
}
}
?>
