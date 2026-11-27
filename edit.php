<?php
/*
 NAMA      : FAUZY OKTAVIAN ETSA FERNANDA
 KELAS     : TI-2A
 NIM       : 250102012
 PRODI     : TEKNIK INFORMATIKA
 PERTEMUAN : TUGAS INDIVIDU PERTEMUAN 10
*/
// edit.php - Menampilkan form edit dan menyimpan perubahan data anggota (UPDATE)

require_once "koneksi.php";

$daftar_jenis = array("Mahasiswa", "Dosen", "Tenaga Kependidikan");
$errors = array();

// 1. Ambil id dari URL (GET) atau dari form (POST)
$id = 0;
if (isset($_POST["id"])) {
    $id = (int) $_POST["id"];
} elseif (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

if ($id <= 0) {
    header("Location: data.php");
    exit;
}

// 2. Ambil data lama dari database
$stmt = mysqli_prepare($koneksi, "SELECT * FROM anggota WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    die("Data anggota dengan id tersebut tidak ditemukan. <a href='data.php'>Kembali</a>");
}

// 3. Isi variabel form dan proses UPDATE bila form disubmit
require "proses_edit_anggota.php";

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Anggota</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h3 { color: #1f3864; }
        table td { padding: 4px 8px 4px 0; vertical-align: top; }
        input[type="text"], input[type="email"], select, textarea { width: 260px; padding: 5px; }
        button { padding: 6px 16px; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; width: 400px; }
    </style>
</head>
<body>
    <h2>Edit Data Anggota</h2>

    <?php if (!empty($errors)) { ?>
        <div class="gagal">
            <ul>
                <?php foreach ($errors as $pesan) { ?>
                    <li><?php echo htmlspecialchars($pesan); ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form action="edit.php" method="post">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <table>
            <tr>
                <td><label for="nomor_anggota">Nomor Anggota</label></td>
                <td><input type="text" id="nomor_anggota" name="nomor_anggota" maxlength="15" value="<?php echo htmlspecialchars($nomor_anggota); ?>" required></td>
            </tr>
            <tr>
                <td><label for="nama_lengkap">Nama Lengkap</label></td>
                <td><input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" value="<?php echo htmlspecialchars($nama_lengkap); ?>" required></td>
            </tr>
            <tr>
                <td><label for="email">Email</label></td>
                <td><input type="email" id="email" name="email" maxlength="100" value="<?php echo htmlspecialchars($email); ?>" required></td>
            </tr>
            <tr>
                <td><label for="no_hp">No HP</label></td>
                <td><input type="text" id="no_hp" name="no_hp" maxlength="15" value="<?php echo htmlspecialchars($no_hp); ?>" required></td>
            </tr>
            <tr>
                <td><label for="jenis_anggota">Jenis Anggota</label></td>
                <td>
                    <select id="jenis_anggota" name="jenis_anggota" required>
                        <option value="">-- Pilih Jenis Anggota --</option>
                        <?php foreach ($daftar_jenis as $j) { ?>
                            <option value="<?php echo htmlspecialchars($j); ?>" <?php echo $jenis_anggota === $j ? "selected" : ""; ?>><?php echo htmlspecialchars($j); ?></option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="alamat">Alamat</label></td>
                <td><textarea id="alamat" name="alamat" rows="3"><?php echo htmlspecialchars($alamat); ?></textarea></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="simpan">Simpan Perubahan</button>
                    <a href="data.php">Batal</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
