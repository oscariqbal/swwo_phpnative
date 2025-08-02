<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h3 class="mb-4">Halaman User</h3>
        <p><a href="user_tambah.php" class="btn btn-success mb-3">Tambah User</a></p>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>No.</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Nama Lengkap</th>
                        <th>NIM</th>
                        <th>Kelola</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        include "config.php";
                        
                        $sql = "SELECT user_nama, user_password, user_namalengkap, user_nim FROM users ORDER BY user_namalengkap";
                        $hasil = mysqli_query($config, $sql);
                        $no = 1;
                        while ($data = mysqli_fetch_array($hasil)){
                    ?>
                    <tr>
                        <td><?php echo $no ; ?></td>
                        <td><?php echo $data['user_nama'] ; ?></td>
                        <td><?php echo $data['user_password'] ; ?></td>
                        <td><?php echo $data['user_namalengkap'] ; ?></td>
                        <td><?php echo $data['user_nim'] ; ?></td>
                        <td class="text-center">
                            <a href="user_edit.php?user_nama=<?php echo $data['user_nama'];?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="user_hapus.php?user_nama=<?php echo $data['user_nama'];?>" class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                    <?php
                        $no++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <p>Kembali ke <a href="welcome.php" class="btn btn-secondary">Control Panel</a></p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
