<?php
// Jika sudah terlanjur login, lempar langsung ke halaman mahasiswa
if (isset($_SESSION['login_status'])) {
    echo "<script>window.location='index.php?modul=mahasiswa';</script>";
    exit;
}

$pesanError = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Ambil akun berdasarkan username, lalu verifikasi password hash.
    $stmt = mysqli_prepare($conn, "SELECT id, username, nama_lengkap, password FROM admin_users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    // Kompatibilitas: password lama berbentuk teks biasa tetap dapat login satu kali,
    // kemudian langsung diubah menjadi password hash.
    $validPassword = $user && (
        password_verify($password, $user['password']) ||
        hash_equals((string) $user['password'], (string) $password)
    );

    if ($validPassword) {
        if (!password_get_info($user['password'])['algo']) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $update = mysqli_prepare($conn, "UPDATE admin_users SET password = ? WHERE id = ?");
            mysqli_stmt_bind_param($update, "si", $hash, $user['id']);
            mysqli_stmt_execute($update);
        }

        session_regenerate_id(true);
        $_SESSION['login_status'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

        setcookie('last_user', $username, time() + 86400, "/");
        echo "<script>alert('Login berhasil, Selamat datang!'); window.location='index.php?modul=mahasiswa';</script>";
        exit;
    } else {
        $pesanError = "Username atau password salah!";
    }
}

// Ambil nilai dari Cookie jika ada (untuk fitur auto-fill username)
$savedUser = $_COOKIE['last_user'] ?? '';
?>

<h2 style="color:#2c3e50; margin-top:0;">Form Login Administrator</h2>
<p>Silakan masukkan kredensial akun Anda untuk mengakses fitur pengelolaan data mahasiswa.</p>

<?php if (!empty($pesanError)): ?>
    <div style="background: #fadbd8; color: #900c3f; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
        <?php echo $pesanError; ?>
    </div>
<?php endif; ?>

<form action="" method="POST">
    <div style="margin-bottom: 12px;">
        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Username:</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($savedUser); ?>" required
            style="width: 100%; padding: 8px; box-sizing: border-box;">
    </div>
    <div style="margin-bottom: 15px;">
        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Password:</label>
        <input type="password" name="password" required style="width: 100%; padding: 8px; box-sizing: border-box;">
    </div>
    <button type="submit" name="login"
        style="background: #27ae60; color: white; padding: 10px 15px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">Masuk
        Sistem</button>
</form>