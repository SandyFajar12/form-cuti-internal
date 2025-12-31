<?php
session_start(); // Start session nya
session_destroy(); // Hapus semua session

header("location: bandung.php"); // Redirect ke halaman index.php
?>
