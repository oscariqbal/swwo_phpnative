<?php
require_once "config.php";

$sql = "SELECT user_nama, user_password FROM users";
$result = mysqli_query($config, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $username = $row['user_nama'];
        $plain_password = $row['user_password'];

        $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

        $update_sql = "UPDATE users SET user_password = ? WHERE user_nama = ?";
        if ($update_stmt = mysqli_prepare($config, $update_sql)) {
            mysqli_stmt_bind_param($update_stmt, "ss", $hashed_password, $username);
            mysqli_stmt_execute($update_stmt);
            mysqli_stmt_close($update_stmt);
        }
    }
    echo "Password berhasil di-hash dan diperbarui di database.";
} else {
    echo "Gagal mengambil pengguna dari database.";
}

mysqli_close($config);
?>
