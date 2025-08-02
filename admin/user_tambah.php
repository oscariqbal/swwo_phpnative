<!DOCTYPE html>
<html>
<head>
    <title>Halaman Tambah Data</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
</head>
<body>
    <div class="container">
        <h2 class="mt-4 mb-4">Tambah Data User</h2>
        <form method="POST" action="user_tambah_action.php">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="text" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="namalengkap" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="namalengkap" name="namalengkap" required>
            </div>
            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input type="text" class="form-control" id="nim" name="nim" required>
            </div>
            <input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
            <input type="reset" name="batal" class="btn btn-danger">
            <input type="button" value="Kembali" class="btn btn-secondary" onclick="history.back()">
        </form>
    </div>
</body>
</html>