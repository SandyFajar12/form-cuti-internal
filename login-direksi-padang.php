<?php
session_start(); // Start session nya

include "conn.php"; // Load file koneksi.php

$username = mysqli_real_escape_string($connect, $_POST['user']); // Ambil value username yang dikirim dari form
$password = mysqli_real_escape_string($connect, $_POST['pass']); // Ambil value password yang dikirim dari form
$password = md5($password); // Kita enkripsi (encrypt) password tadi dengan md5

// Buat query untuk mengecek apakah ada data user dengan username dan password yang dikirim dari form
$sql = mysqli_query($connect, "SELECT * FROM login_padang WHERE user='".$username."' AND pass='".$password."'");
$data = mysqli_fetch_array($sql); // Ambil datanya dari hasil query tadi

// Cek apakah variabel $data ada datanya atau tidak
if( ! empty($data)){ // Jika tidak sama dengan empty (kosong)
	$_SESSION['user'] = $data['user']; // Set session untuk username (simpan username di session)
	$_SESSION['karyawan'] = $data['karyawan']; // Set session untuk nama (simpan nama di session)
	
	setcookie("message","delete",time()-1); // Kita delete cookie message
	
	header("location: list-cuti-padang.php"); // Kita redirect ke halaman welcome.php
}else{ // Jika $data nya kosong
	// Buat sebuah cookie untuk menampung data pesan kesalahan
	setcookie("message", "Maaf, Username atau Password salah", time()+3600);
	
	header("location: direksi-padang.php"); // Redirect kembali ke halaman index.php
}
?>
