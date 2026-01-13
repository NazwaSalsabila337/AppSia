<?php
session_start();

// hapus semua data sesi
session_unset();

//hapus sesi dari penyimpanan
session_destroy();

//redirect ke halaman login atau halaman lainnya
header("location: index.php");
exit;
?>