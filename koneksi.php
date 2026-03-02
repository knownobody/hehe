<?php
$conn = mysqli_connect("localhost","root","","school");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>