<?php
// proses_edit_anggota.php - Dipanggil dari edit.php (membutuhkan $data, $id, $koneksi, $errors, $daftar_jenis)
if (!isset($data)) {
    header("Location: data.php");
    exit;
}

// Isi awal form dengan data lama
$nomor_anggota = $data["no_anggota"];
$nama_lengkap  = $data["nama_lengkap"];
$email         = $data["email"];
$no_hp         = $data["no_hp"];
$jenis_anggota = $data["jenis_anggota"];
$alamat        = isset($data["alamat"]) ? $data["alamat"] : "";

// 3. Bila form disubmit, validasi lalu UPDATE
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["simpan"])) {
    $nomor_anggota = isset($_POST["nomor_anggota"]) ? trim($_POST["nomor_anggota"]) : "";
    $nama_lengkap  = isset($_POST["nama_lengkap"])  ? trim($_POST["nama_lengkap"])  : "";
    $email         = isset($_POST["email"])         ? trim($_POST["email"])         : "";
    $no_hp         = isset($_POST["no_hp"])         ? trim($_POST["no_hp"])         : "";
    $jenis_anggota = isset($_POST["jenis_anggota"]) ? trim($_POST["jenis_anggota"]) : "";
    $alamat        = isset($_POST["alamat"])        ? trim($_POST["alamat"])        : "";

    if ($nomor_anggota === "") {
        $errors[] = "Nomor anggota tidak boleh kosong.";
    } elseif (!ctype_digit($nomor_anggota) || strlen($nomor_anggota) > 15) {
        $errors[] = "Nomor anggota harus berupa angka dengan maksimal 15 digit.";
    }
    if ($nama_lengkap === "") {
        $errors[] = "Nama lengkap tidak boleh kosong.";
    } elseif (strlen($nama_lengkap) > 100) {
        $errors[] = "Nama lengkap maksimal 100 karakter.";
    }
    if ($email === "") {
        $errors[] = "Email tidak boleh kosong.";
    } elseif (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email harus valid dan maksimal 100 karakter.";
    }
    if ($no_hp === "") {
        $errors[] = "Nomor HP tidak boleh kosong.";
    } elseif (!ctype_digit($no_hp) || strlen($no_hp) > 15) {
        $errors[] = "Nomor HP harus berupa angka dengan maksimal 15 digit.";
    }
    if ($jenis_anggota === "") {
        $errors[] = "Jenis anggota wajib dipilih.";
    } elseif (!in_array($jenis_anggota, $daftar_jenis, true)) {
        $errors[] = "Jenis anggota tidak valid.";
    }

    if (empty($errors)) {
        $sql = "UPDATE anggota SET no_anggota = ?, nama_lengkap = ?, email = ?, no_hp = ?, jenis_anggota = ?, alamat = ? WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssssssi", $nomor_anggota, $nama_lengkap, $email, $no_hp, $jenis_anggota, $alamat, $id);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: data.php?status=diubah");
                exit;
            }
            $errors[] = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "Gagal menyimpan data: " . mysqli_error($koneksi);
        }
    }
}
?>