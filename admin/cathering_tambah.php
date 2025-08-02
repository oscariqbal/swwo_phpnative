<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Katering</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Tambah Data Katering</h2>
        <form action="cathering_tambah_action.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nama_paket">Nama Paket:</label>
                <input type="text" class="form-control" id="nama_paket" name="nama_paket" required>
            </div>
            <div class="form-group">
                <label>Menu:</label>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="snack" name="snack">
                    <label class="form-check-label" for="snack">Snack</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="nasi_putih" name="nasi_putih">
                    <label class="form-check-label" for="nasi_putih">Nasi Putih</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="sup_ayam" name="sup_ayam">
                    <label class="form-check-label" for="sup_ayam">Sup Ayam</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="sambel_goreng_kombinasi" name="sambel_goreng_kombinasi">
                    <label class="form-check-label" for="sambel_goreng_kombinasi">Sambel Goreng Kombinasi</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="oseng_sosis" name="oseng_sosis">
                    <label class="form-check-label" for="oseng_sosis">Oseng Sosis</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="bihun_goreng" name="bihun_goreng">
                    <label class="form-check-label" for="bihun_goreng">Bihun Goreng</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="kerupuk_udang" name="kerupuk_udang">
                    <label class="form-check-label" for="kerupuk_udang">Kerupuk Udang</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="ice_cream" name="ice_cream">
                    <label class="form-check-label" for="ice_cream">Ice Cream</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="pudding" name="pudding">
                    <label class="form-check-label" for="pudding">Pudding</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="buah_iris" name="buah_iris">
                    <label class="form-check-label" for="buah_iris">Buah Iris</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="es_teh" name="es_teh">
                    <label class="form-check-label" for="es_teh">Es Teh</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="minuman_bersoda" name="minuman_bersoda">
                    <label class="form-check-label" for="minuman_bersoda">Minuman Bersoda</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="daging_ayam_sapi" name="daging_ayam_sapi">
                    <label class="form-check-label" for="daging_ayam_sapi">Daging Ayam/Sapi</label>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Tambah Paket</button>
            <button type="reset" class="btn btn-secondary">Reset</button>
            <a href="halamanservices.php" class="btn btn-primary">Kembali</a>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
