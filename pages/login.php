
<?php
if (!empty($_SESSION['login_status'])) {
    echo '<p>Anda sudah login sebagai admin.</p>';
    echo '<p><a href="index.php?modul=mahasiswa">Buka Data Mahasiswa</a></p>';
    return;
}

$pesanError = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);

$savedUser = $_COOKIE['last_user'] ?? '';
?>

<h2 style="color:#2c3e50; margin-top:0;">
    Form Login Administrator
</h2>

<p>Silakan login untuk mengelola data mahasiswa.</p>

<?php if ($pesanError !== ''): ?>
    <p style="color:#c0392b;">
        <?= htmlspecialchars($pesanError) ?>
    </p>
<?php endif; ?>

<form action="index.php?modul=login" method="POST">
    <p>
        <label>Username:</label><br>
        <input
            type="text"
            name="username"
            value="<?= htmlspecialchars($savedUser) ?>"
            required
        >
    </p>

    <p>
        <label>Password:</label><br>
        <input type="password" name="password" required>
    </p>

    <button type="submit">Masuk Sistem</button>
</form>
