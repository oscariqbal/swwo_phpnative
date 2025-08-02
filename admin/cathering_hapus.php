<?php
include "config.php";

$id_cathering = intval($_GET['id_cathering']);

$sql = "DELETE FROM services_cathering WHERE id_cathering = '$id_cathering'";

if (mysqli_query($config, $sql)) {
    if (mysqli_affected_rows($config) > 0) {
        echo "<script>alert('Data berhasil dihapus'); window.location.href = 'halamanservices.php';</script>";
    } else {
        echo "<script>alert('Data tidak ditemukan atau sudah terhapus'); window.location.href = 'halamanservices.php';</script>";
    }
} else {
    $error_message = mysqli_error($config);
    echo "<script>alert('Terjadi kesalahan: " . $error_message . "'); window.location.href = 'halamanservices.php';</script>";
}
mysqli_close($config);
?>
