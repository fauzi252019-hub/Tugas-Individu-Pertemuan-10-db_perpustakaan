<?php
//1. Mulai session dan sambungkan ke database
session_start();
require_once "koneksi.php";

//2. Ambil input (SETELAH require koneksi.php, karena koneksi.php juga memakai
//   variabel $username dan $password sehingga akan menimpa input user)
$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password = isset($_POST["password"]) ? trim($_POST["password"]) : "";



//3. cari user berdasarkan username di database

$query = "SELECT id, username, password, nama_lengkap FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

//4. Verifikasi password (pesan error sengaja dibuat umum)
if ($user && password_verify($password, $user['password'])) {

// Cegah sesion fixation
session_regenerate_id(true);    

$_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["nama_lengkap"] = $user["nama_lengkap"];

    header("Location: data.php");
    exit;

}
$_SESSION["login_error"] = "Username atau password salah.";
header("Location: login.php");
exit;

?>