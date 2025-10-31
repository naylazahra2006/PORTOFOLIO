<?php
// includes/config.php
$host = "Localhost";
$user = "root";
$pass = "";
$db = "portfolio_db";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn)  {
    die("koneksi gagal: . mysql_connect_error"());
}
?>