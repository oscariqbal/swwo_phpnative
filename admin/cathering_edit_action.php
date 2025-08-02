<?php
include "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_cathering = $_POST['id_cathering'];
    $nama_paket = $_POST['nama_paket'];
    $snack = isset($_POST['snack']) ? 1 : 0;
    $nasi_putih = isset($_POST['nasi_putih']) ? 1 : 0;
    $sup_ayam = isset($_POST['sup_ayam']) ? 1 : 0;
    $sambel_goreng_kombinasi = isset($_POST['sambel_goreng_kombinasi']) ? 1 : 0;
    $oseng_sosis = isset($_POST['oseng_sosis']) ? 1 : 0;
    $bihun_goreng = isset($_POST['bihun_goreng']) ? 1 : 0;
    $kerupuk_udang = isset($_POST['kerupuk_udang']) ? 1 : 0;
    $ice_cream = isset($_POST['ice_cream']) ? 1 : 0;
    $pudding = isset($_POST['pudding']) ? 1 : 0;
    $buah_iris = isset($_POST['buah_iris']) ? 1 : 0;
    $es_teh = isset($_POST['es_teh']) ? 1 : 0;
    $minuman_bersoda = isset($_POST['minuman_bersoda']) ? 1 : 0;
    $daging_ayam_sapi = isset($_POST['daging_ayam_sapi']) ? 1 : 0;

    $sql = "UPDATE services_cathering SET
            nama_paket = '$nama_paket',
            snack = $snack,
            nasi_putih = $nasi_putih,
            sup_ayam = $sup_ayam,
            sambel_goreng_kombinasi = $sambel_goreng_kombinasi,
            oseng_sosis = $oseng_sosis,
            bihun_goreng = $bihun_goreng,
            kerupuk_udang = $kerupuk_udang,
            ice_cream = $ice_cream,
            pudding = $pudding,
            buah_iris = $buah_iris,
            es_teh = $es_teh,
            minuman_bersoda = $minuman_bersoda,
            daging_ayam_sapi = $daging_ayam_sapi
            WHERE id_cathering = $id_cathering";

    if (mysqli_query($config, $sql)) {
        echo "<script>alert('Data berhasil diperbarui'); window.location.href = 'halamanservices.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan: " . mysqli_error($config) . "'); window.location.href = 'cathering_edit.php?id_cathering=$id_cathering';</script>";
    }

    mysqli_close($config);
} else {
    echo "Invalid request method";
}
