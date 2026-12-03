<?php
session_start();

$_SESSION = [];

//Hapus cookie session (PHPSESSID) di browser
// session_destroy() hanya menghapus data session di server
// Sedangkan cookie di browser harus dihapus sendiri
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $p["path"],
        $p["domain"],
        $p["secure"],
        $p["httponly"]
    );
}

session_destroy();
header("Location: login.php");
exit;
