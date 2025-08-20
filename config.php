<?php
$servername = "localhost";
$username = "root";
$passwd = "";
$dbname = "e-learning";

$conn = mysqli_connect($servername, $username, $passwd, $dbname);

if (!$conn) {
    die("Koneksi gagal: ". mysqli_connect_error());
}
?>