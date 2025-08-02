<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Control Panel</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-responsive {
            margin-bottom: 1rem;
            overflow-x: auto;
        }
        .table th, .table td {
            text-align: center;
        }
        .btn-group {
            margin-bottom: 1rem;
        }
        .container {
            max-width: 1200px;
        }
        .alert {
            margin-top: 1rem;
        }
        .btn-group .btn.active {
            background-color: #0056b3;
            color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 1);
        }
    </style>
</head>
<body>
    <?php
    session_start();
    $current_page = basename($_SERVER['PHP_SELF']);
    if (isset($_SESSION['username'])) { ?>
        <div class="container mt-5">
            <div class="text-center">
                <h2>About</h2>
                <div class="btn-group mt-4 mb-4" role="group" aria-label="Basic example">
                    <a href='halamanhome.php' class="btn btn-primary mr-2 <?php echo ($current_page == 'halamanhome.php') ? 'active' : ''; ?>">Halaman Home</a>
                    <a href='halamanservices.php' class="btn btn-primary mr-2 <?php echo ($current_page == 'halamanservices.php') ? 'active' : ''; ?>">Halaman Services</a>
                    <a href='halamanabout.php' class="btn btn-primary mr-2 <?php echo ($current_page == 'halamanabout.php') ? 'active' : ''; ?>">Halaman About</a>
                    <a href='halamancontact.php' class="btn btn-primary <?php echo ($current_page == 'halamancontact.php') ? 'active' : ''; ?>">Halaman Contact</a>
                </div>
                <div class="mb-4">
                    <a href='welcome.php' class="btn btn-secondary">Control Panel</a>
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
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
