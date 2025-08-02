<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Control Panel</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php
    session_start();
    if (isset($_SESSION['username'])) { ?>
        <div class="container mt-5">
            <div class="text-center">
                <h1>Control Panel</h1>
                <h5 class="mt-4">Selamat Datang, "<?php echo $_SESSION['username']; ?>"</h5>
                <div class="btn-group mt-4" role="group" aria-label="Basic example">
                    <a href='halamanhome.php' class="btn btn-primary mr-2">Halaman Home</a>
                    <a href='halamanservices.php' class="btn btn-primary mr-2">Halaman Services</a>
                    <a href='halamanabout.php' class="btn btn-primary mr-2">Halaman About</a>
                    <a href='halamancontact.php' class="btn btn-primary">Halaman Contact</a>
                </div>
                <div class="mt-5">
                    <a href='halamanuser.php' class="btn btn-secondary">Halaman User</a>
                    <button type="submit" class="btn btn-danger">Logout</button>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="container mt-5">
            <div class="alert alert-danger text-center" role="alert">
                <h2>Maaf...</h2>
                <p>Anda tidak berhak mengakses halaman ini. Silahkan <a href="login.php">Login</a> terlebih dahulu.</p>
            </div>
        </div>
    <?php } ?>
    <!-- Bootstrap JS dan jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
