<?php
$config = mysqli_connect("localhost", "root","", "db_swwo");
if (!$config){
    die('Gagal terhubung ke MySqli :'.mysqli_connect_error());
}
?>