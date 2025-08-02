<?php
include "config.php";

$nama_pria = $_POST['nama_pria'] ?? null;
$nama_wanita = $_POST['nama_wanita'] ?? null;
$nomor_kontak = $_POST['nomor_kontak'] ?? null;
$tanggal_acara = $_POST['tanggal_acara'] ?? null;
$lokasi_acara = $_POST['lokasi_acara'] ?? null;
$paket = $_POST['paket'] ?? null;
$pesan = $_POST['pesan'] ?? null;

    $sql = "INSERT INTO contact_form (nama_pria, nama_wanita, nomor_kontak, tanggal_acara, lokasi_acara, paket, pesan) 
    VALUES ('$nama_pria', '$nama_wanita', '$nomor_kontak', '$tanggal_acara', '$lokasi_acara', '$paket', '$pesan')";

    $hasil = mysqli_query($config, $sql);
    if ($hasil) {
        echo "<script>alert('Form berhasil ditambahkan'); window.location.href = 'contacts.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($config) . "'); window.location.href = 'contacts.php';</script>";
    }
    
$config->close();
?>
