<?php
function renderKontenHalaman($conn, $modul)
{
    $stmt = mysqli_prepare($conn, 'SELECT judul, isi FROM halaman WHERE modul = ? LIMIT 1');
    if (!$stmt) {
        echo '<p style="color:red;">Gagal menyiapkan pembacaan halaman: '
            . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . '</p>';
        return;
    }

    mysqli_stmt_bind_param($stmt, 's', $modul);
    if (!mysqli_stmt_execute($stmt)) {
        echo '<p style="color:red;">Gagal memuat halaman: '
            . htmlspecialchars(mysqli_stmt_error($stmt), ENT_QUOTES, 'UTF-8') . '</p>';
        mysqli_stmt_close($stmt);
        return;
    }

    if (!mysqli_stmt_bind_result($stmt, $judul, $isi)) {
        echo '<p style="color:red;">Gagal membaca hasil halaman: '
            . htmlspecialchars(mysqli_stmt_error($stmt), ENT_QUOTES, 'UTF-8') . '</p>';
        mysqli_stmt_close($stmt);
        return;
    }

    $fetch = mysqli_stmt_fetch($stmt);
    $fetchError = $fetch === false ? mysqli_stmt_error($stmt) : '';
    mysqli_stmt_close($stmt);

    if ($fetch === false) {
        echo '<p style="color:red;">Gagal mengambil data halaman dari database: '
            . htmlspecialchars($fetchError, ENT_QUOTES, 'UTF-8') . '</p>';
        return;
    }
    if ($fetch === null) {
        echo '<p style="color:#c0392b;">Konten halaman belum tersedia di database.</p>';
        return;
    }
    ?>
    <h2 style="color:#2c3e50; margin-top:0;"><?php echo htmlspecialchars($judul, ENT_QUOTES, 'UTF-8'); ?></h2>
    <?php echo $isi; ?>
    <?php
}
?>
