<?php
session_start();
include "config.php";

if (isset($_GET['id_cathering']) && is_numeric($_GET['id_cathering'])) {
    $id_cathering = intval($_GET['id_cathering']);
    $sql = "SELECT * FROM services_cathering WHERE id_cathering = $id_cathering;";
    $result = mysqli_query($config, $sql);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        echo "<div class='alert alert-danger'>Data tidak ditemukan!</div>";
        exit;
    }
} else {
    echo "<div class='alert alert-danger'>ID paket tidak valid!</div>";
    exit;
}

mysqli_close($config);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Katering</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Edit Data Katering</h2>
        <form action="cathering_edit_action.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_cathering" value="<?php echo $data['id_cathering']; ?>">
            <div class="form-group">
                <label for="nama_paket">Nama Paket</label>
                <input type="text" class="form-control" id="nama_paket" name="nama_paket" value="<?php echo htmlspecialchars($data['nama_paket']); ?>" required>
            </div>
            <div class="form-group">
                <label for="snack">Snack</label>
                <input type="checkbox" id="snack" name="snack" value="1" <?php echo $data['snack'] ? 'checked' : ''; ?>>
            </div>
            <div class="form-group">
                <label for="nasi_putih">Nasi Putih</label>
                <input type="checkbox" id="nasi_putih" name="nasi_putih" value="1" <?php echo $data['nasi_putih'] ? 'checked' : ''; ?>>
            </div>
            <div class="form-group">
                <label for="sup_ayam">Sup Ayam</label>
                <input type="checkbox" id="sup_ayam" name="sup_ayam" value="1" <?php echo $data['sup_ayam'] ? 'checked' : ''; ?>>
            </div>
            <div class="form-group">
                <label for="sambel_goreng_kombinasi">Sambel Goreng Kombinasi</label>
                <input type="checkbox" id="sambel_goreng_kombinasi" name="sambel_goreng_kombinasi" value="1" <?php echo $data['sambel_goreng_kombinasi'] ? 'checked' : ''; ?>>
            </div>
            <div class="form-group">
                <label for="oseng_sosis">Oseng Sosis</label>
                <input type="checkbox" id="oseng_sosis" name="oseng_sosis" value="1" <?php echo $data['oseng_sosis'] ? 'checked' : ''; ?>>
            </div>
            <div class="form-group">
                <label for="bihun_goreng">Bihun Goreng</label>
                <input type="checkbox" id="bihun_goreng" name="bihun_goreng" value="1" <?php echo $data['bihun_goreng'] ? 'checked' : ''; ?>>
            </div>
            <div class="form-group">
                <label for="kerupuk_udang">Kerupuk Udang</label>
                <input type="checkbox" id="kerupuk_udang" name="kerupuk_udang" value="1" <?php echo $data['kerupuk_udang'] ? 'checked' : ''; ?>>
            </div>
            <div class="form-group">
                <label for="ice_cream">Ice Cream</label>
                <input type="checkbox" id="ice_cream" name="ice_cream" value="1" <?php echo $data['ice_cream'] ? 'checked' : ''; ?>>
            </div>
            <div class="form-group">
                <label for="pudding">Pudding</label>
                <input type="checkbox" id="pudding" name="pudding" value="1" <?php echo $data['pudding'] ? 'checked' : ''; ?>>
            </div>
            <div class="form-group">
                <label for="buah_iris">Buah Iris</label>
                <input type="checkbox" id="buah_iris" name="buah_iris" value="1" <?php echo $data['buah_iris'] ? 'checked' : ''; ?>>
            </div>
            <div class="form-group">
                <label for="es_teh">Es Teh</label>
                <input type="checkbox" id="es_teh" name="es_teh" value="1" <?php echo $data['es_teh'] ? 'checked' : ''; ?>>
            </div>
            <div class="form-group">
                <label for="minuman_bersoda">Minuman Bersoda</label>
                <input type="checkbox" id="minuman_bersoda" name="minuman_bersoda" value="1" <?php echo $data['minuman_bersoda'] ? 'checked' : ''; ?>>
            </div>
            <div class="form-group">
                <label for="daging_ayam_sapi">Daging Ayam/Sapi</label>
                <input type="checkbox" id="daging_ayam_sapi" name="daging_ayam_sapi" value="1" <?php echo $data['daging_ayam_sapi'] ? 'checked' : ''; ?>>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="halamanservices.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
