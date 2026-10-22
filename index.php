<?php
session_start();
require_once 'koneksi.php';

$modul = $_GET['modul'] ?? 'beranda';

$allowedModules = [
    'beranda',
    'profil',
    'mahasiswa',
    'mahasiswa_tambah',
    'mahasiswa_edit',
    'mahasiswa_hapus',
    'kontak',
    'login',
    'logout'
];

$protectedModules = [
    'mahasiswa',
    'mahasiswa_tambah',
    'mahasiswa_edit',
    'mahasiswa_hapus'
];

// Proses logout sebelum header HTML
if ($modul === 'logout') {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => 'Lax'
        ]);
    }

    session_destroy();
    header('Location: index.php?modul=beranda');
    exit;
}

// Lindungi halaman CRUD
if (
    in_array($modul, $protectedModules, true) &&
    empty($_SESSION['login_status'])
) {
    header('Location: index.php?modul=login');
    exit;
}

// Proses login sebelum header HTML
if ($modul === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare(
        $conn,
        'SELECT username, nama_lengkap
         FROM admin_users
         WHERE username = ? AND password = ?
         LIMIT 1'
    );

    mysqli_stmt_bind_param($stmt, 'ss', $username, $password);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $dbUsername, $namaLengkap);

    if (mysqli_stmt_fetch($stmt)) {
        mysqli_stmt_close($stmt);

        session_regenerate_id(true);
        $_SESSION['login_status'] = true;
        $_SESSION['username'] = $dbUsername;
        $_SESSION['nama_lengkap'] = $namaLengkap;

        // Cookie hanya mengingat username, bukan password.
        setcookie('last_user', $username, [
            'expires' => time() + 86400,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        header('Location: index.php?modul=mahasiswa');
        exit;
    }

    mysqli_stmt_close($stmt);
    $_SESSION['login_error'] = 'Username atau password salah!';
    header('Location: index.php?modul=login');
    exit;
}

include 'header.php';

if (in_array($modul, $allowedModules, true)) {
    $fileTujuan = __DIR__ . '/pages/' . $modul . '.php';

    if (is_file($fileTujuan)) {
        include $fileTujuan;
    } else {
        echo '<p style="color:red;">Berkas halaman tidak ditemukan.</p>';
    }
} else {
    echo '<h2>Error 404: Halaman Tidak Ditemukan!</h2>';
}

include 'footer.php';
?>