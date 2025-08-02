<!DOCTYPE html>
<html>
<head>
    <title>Halaman Ubah Data</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
</head>
<body>
    <?php
        include "config.php";

        $user = $_GET['user_nama'];
        $sql = "SELECT * FROM users WHERE user_nama = '$user'";
        $hasil = mysqli_query($config, $sql);
        $data = mysqli_fetch_assoc($hasil);
    ?>
    <div class="container">
        <h2 class="mt-4 mb-4">Ubah Data User</h2>
        <form method="POST" action="user_edit_action.php">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" value="<?php echo $data['user_nama']?>" disabled>
                <input type="text" class="form-control" name="username" value="<?php echo $data['user_nama']?>" hidden>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="text" class="form-control" name="password" value="<?php echo $data['user_password']?>">
            </div>
            <div class="mb-3">
                <label for="namalengkap" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" name="namalengkap" value="<?php echo $data['user_namalengkap']?>">
            </div>
            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input type="text" class="form-control" name="nim" value="<?php echo $data['user_nim']?>">
            </div>
            <input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
            <input type="reset" name="batal" class="btn btn-danger">
            <input type="button" value="Kembali" class="btn btn-secondary" onclick="history.back()">
        </form>
    </div>
</body>
</html>