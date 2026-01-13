<?php
include_once "koneksi.php";
// Enkripsi password
$password = password_hash('123', PASSWORD_BCRYPT);
// Query insert user
$query = "INSERT INTO tbl_pengguna (
    username,
    password,
    nama_lengkap,
    email,
    jabatan,
    hak_akses
) 
VALUES (
    'admin',
    '$password',
    'Administrator Web',
    'admin@gmail.com',
    'Administrator',
    'admin'
)";
// Eksekusi query
if ($koneksi->query($query)) {
    echo "Data user berhasil ditambah";
} else {
    echo "Data user gagal ditambah";
}
mysqli_close($koneksi);
?>
