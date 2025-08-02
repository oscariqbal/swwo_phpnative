<?php
header('Content-Type: application/json');

// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_swwo"; // Nama database

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ambil data paket dari database
$sql = "SELECT id_cathering, nama_paket FROM services_cathering"; // Nama tabel dan kolom yang sesuai
$result = $conn->query($sql);

$pakets = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $pakets[] = [
            'id_cathering' => $row['id_cathering'],
            'nama_paket' => $row['nama_paket']
        ];
    }
}

echo json_encode($pakets); // Mengeluarkan data dalam format JSON

// Tutup koneksi
$conn->close();
?>
