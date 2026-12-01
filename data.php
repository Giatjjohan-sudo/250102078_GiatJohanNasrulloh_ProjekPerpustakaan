<?php
require_once "koneksi.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";

$sql    = "SELECT id, no_anggota, nama_lengkap, email, no_hp, jenis_anggota, alamat FROM anggota ORDER BY id ASC";
$hasil  = mysqli_query($koneksi, $sql);
$jumlah = $hasil ? mysqli_num_rows($hasil) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h2 { color: #1f3864; }
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32; padding: 10px; width: 420px; }
        table { border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; }
        th { background: #f4f6f9; text-align: left; }
    </style>
</head>
<body>
    <h2>Data Anggota Perpustakaan</h2>

    <?php if ($status === "hapus_sukses") { ?>
        <p class="sukses">Data anggota berhasil dihapus.</p>
    <?php } ?>

    <p>Total data: <?php echo $jumlah; ?></p>
    <p><a href="form_anggota.php">+ Tambah Anggota Baru</a></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Anggota</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>No. HP</th>
                <th>Jenis Anggota</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($jumlah > 0) { ?>
                <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($baris["no_anggota"]); ?></td>
                        <td><?php echo htmlspecialchars($baris["nama_lengkap"]); ?></td>
                        <td><?php echo htmlspecialchars($baris["email"]); ?></td>
                        <td><?php echo htmlspecialchars($baris["no_hp"]); ?></td>
                        <td><?php echo htmlspecialchars($baris["jenis_anggota"]); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($baris["alamat"])); ?></td>
                        <td>
                            <form action="hapus_anggota.php" method="post" onsubmit="return confirm('Yakin ingin menghapus data ini?');" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo (int) $baris["id"]; ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="8" style="text-align:center;">Belum ada data anggota.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
<?php
if ($hasil) {
    mysqli_free_result($hasil);
}
mysqli_close($koneksi);
?>