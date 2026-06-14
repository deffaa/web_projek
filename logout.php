<?php
//Jalankan session di server
session_start();

//Hapus semua variabel session yang tersimpan
session_unset();

//Hapus data session dari memori server secara permanen
session_destroy();

//Lempar kembali user ke halaman login utama
header("Location: index.php");
exit();
?>