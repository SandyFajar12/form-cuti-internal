<?php

$host="localhost";
$user="root"; // formcuti
$password=""; //Regency2@
$db="formcuti";

$kon = mysqli_connect($host,$user,$password,$db);
if (!$kon){
	  die("Koneksi gagal:".mysqli_connect_error());
}
?>