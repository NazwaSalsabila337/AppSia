<?php
session_start();
include_once("../../koneksi.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $jabatan = $_POST['jabatan'];
    $email = $_POST['email'];
    $hak_akses = $_POST['hak_akses'];

    if ($_GET['act'] == "insert") {
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $query = "INSERT INTO tbl_pengguna (username, password, nama_lengkap, jabatan, email, hak_akses) 
                  VALUES ('$username', '$passwordHash', '$nama_lengkap', '$jabatan', '$email', '$hak_akses')";
        $exec = mysqli_query($koneksi, $query);
        $_SESSION['pesan'] = $exec ? "Data pengguna berhasil ditambahkan" : "Data pengguna gagal ditambahkan";
        header("Location: ../../dashboard.php?modul=pengguna");
        exit();

    // UPDATE
} elseif ($_GET['act'] == "update") {
    $user_id = $_POST['user_id'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $jabatan = $_POST['jabatan'];
    $email = $_POST['email'];
    $hak_akses = $_POST['hak_akses'];

    // Jika password dikosongkan, jangan update password
    if (empty($password)) {
        $query = "UPDATE tbl_pengguna SET 
                    nama_lengkap = '$nama_lengkap',
                    jabatan = '$jabatan',
                    email = '$email',
                    hak_akses = '$hak_akses'
                  WHERE user_id = '$user_id'";
    } else {
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $query = "UPDATE tbl_pengguna SET 
                    password = '$passwordHash',
                    nama_lengkap = '$nama_lengkap',
                    jabatan = '$jabatan',
                    email = '$email',
                    hak_akses = '$hak_akses'
                  WHERE user_id = '$user_id'";
    }

    $exec = mysqli_query($koneksi, $query);
    $_SESSION['pesan'] = $exec ? "Data akun telah diubah" : "Data akun gagal diubah";
    header("Location: ../../dashboard.php?modul=pengguna");
    exit();
}
    //Hapus
} elseif ($_GET['act'] == "delete" && isset($_GET['id'])) {
    $id = $_GET['id']; // atau gunakan fungsi safe() jika tersedia
    $query = "DELETE FROM tbl_pengguna WHERE user_id='$id'";
    $exec = mysqli_query($koneksi, $query);

    $_SESSION['pesan'] = $exec ? "Data pengguna telah dihapus" : "Data akun gagal dihapus";
    header("Location: ../../dashboard.php?modul=pengguna");
    exit();
}
?>

