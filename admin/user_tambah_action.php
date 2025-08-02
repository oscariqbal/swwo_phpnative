<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);
    $nama = trim($_POST['namalengkap']);
    $nim = trim($_POST['nim']);

    if (empty($user) || empty($pass) || empty($nama) || empty($nim)) {
        $message = "Semua field harus diisi.";
        $message_type = "danger";
    } else {
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (user_nama, user_password, user_namalengkap, user_nim) VALUES (?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($config, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssss", $user, $hashed_password, $nama, $nim);

            if (mysqli_stmt_execute($stmt)) {
                $message = "Data berhasil ditambahkan.";
                $message_type = "success";
            } else {
                $message = "Data gagal disimpan.";
                $message_type = "danger";
            }

            mysqli_stmt_close($stmt);
        }
    }
    mysqli_close($config);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <?php if (isset($message)) : ?>
            <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        <a href="halamanuser.php" class="btn btn-primary">Kembali ke Halaman User</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
