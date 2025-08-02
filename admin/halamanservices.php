<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Services</title>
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
                <h2>Services</h2>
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
            <div class="border shadow-sm p-3 mb-5">
                <h5 class="text-center mb-3">Cathering</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Paket</th>
                                <th>Snack</th>
                                <th>Nasi Putih</th>
                                <th>Sup Ayam</th>
                                <th>Sambel Goreng Kombinasi</th>
                                <th>Oseng Sosis</th>
                                <th>Bihun Goreng</th>
                                <th>Kerupuk Udang</th>
                                <th>Ice Cream</th>
                                <th>Pudding</th>
                                <th>Buah Iris</th>
                                <th>Es Teh</th>
                                <th>Minuman Bersoda</th>
                                <th>Daging Ayam/Sapi</th>
                                <th>Kelola</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                include "config.php";
                                $sql = "SELECT * FROM services_cathering ORDER BY id_cathering";
                                $hasil = mysqli_query($config, $sql);
                                $no = 1;
                                while ($data = mysqli_fetch_array($hasil)) {
                            ?>
                            <tr>
                                <td><?php echo $data['id_cathering']; ?></td>
                                <td><?php echo $data['nama_paket']; ?></td>
                                <td><?php echo $data['snack'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo $data['nasi_putih'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo $data['sup_ayam'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo $data['sambel_goreng_kombinasi'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo $data['oseng_sosis'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo $data['bihun_goreng'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo $data['kerupuk_udang'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo $data['ice_cream'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo $data['pudding'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo $data['buah_iris'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo $data['es_teh'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo $data['minuman_bersoda'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo $data['daging_ayam_sapi'] ? 'Yes' : 'No'; ?></td>
                                <td>
                                    <a href="cathering_edit.php?id_cathering=<?php echo $data['id_cathering']; ?>" class="btn btn-warning btn-sm mb-1">Edit</a>
                                    <a href="cathering_hapus.php?id_cathering=<?php echo $data['id_cathering']; ?>" class="btn btn-danger btn-sm">Hapus</a>
                                </td>
                            </tr>
                            <?php
                                $no++;
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="" role="group" aria-label="Basic example">
                    <a href="cathering_tambah.php" class="btn btn-success mr-2">Tambah Data</a>
                    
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
