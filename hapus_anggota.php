<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data.php");
    exit;
}

$id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;

if ($id <= 0) {
    header("Location: data.php");
    exit;
}

require_once "koneksi.php";

$sql  = "DELETE FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    $eksekusi = mysqli_stmt_execute($stmt);
    $error_db = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);

    if ($eksekusi) {
        header("Location: data.php?status=hapus_sukses");
        exit;
    } else {
        die("Gagal menghapus data: " . htmlspecialchars($error_db));
    }
} else {
    $error_db = mysqli_error($koneksi);
    mysqli_close($koneksi);
    die("Gagal menyiapkan query: " . htmlspecialchars($error_db));
}