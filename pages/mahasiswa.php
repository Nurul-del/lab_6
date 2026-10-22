<?php
require_once __DIR__ . '/../koneksi.php';

$query = mysqli_query(
  $conn,
  "SELECT id, nim, nama, prodi, ipk
     FROM biodata_mhs
     ORDER BY id DESC"
);

if (!$query) {
  die("Gagal mengambil data mahasiswa.");
}
?>

<h2 style="color:#2c3e50; margin-top:0;">Data Mahasiswa</h2>

<table style="width:100%; border-collapse:collapse;">
  <thead>
    <tr style="background-color:#2c3e50; color:white;">
      <th style="padding:10px; border:1px solid #ddd;">No.</th>
      <th style="padding:10px; border:1px solid #ddd;">NIM</th>
      <th style="padding:10px; border:1px solid #ddd;">Nama Mahasiswa</th>
      <th style="padding:10px; border:1px solid #ddd;">Program Studi</th>
      <th style="padding:10px; border:1px solid #ddd;">IPK</th>
      <th style="padding:10px; border:1px solid #ddd;">Aksi</th>
    </tr>
  </thead>

  <tbody>
    <?php if (mysqli_num_rows($query) > 0): ?>
      <?php $no = 1; ?>

      <?php while ($mhs = mysqli_fetch_assoc($query)): ?>
        <tr>
          <td style="padding:10px; border:1px solid #ddd; text-align:center;">
            <?= $no++ ?>
          </td>
          <td style="padding:10px; border:1px solid #ddd;">
            <?= htmlspecialchars($mhs['nim']) ?>
          </td>
          <td style="padding:10px; border:1px solid #ddd;">
            <?= htmlspecialchars($mhs['nama']) ?>
          </td>
          <td style="padding:10px; border:1px solid #ddd;">
            <?= htmlspecialchars($mhs['prodi']) ?>
          </td>
          <td style="padding:10px; border:1px solid #ddd; text-align:center;">
            <?= number_format((float) $mhs['ipk'], 2) ?>
          </td>
          <td style="padding:10px; border:1px solid #ddd; text-align:center; white-space:nowrap;">
            <a href="pages/edit_mahasiswa.php?id=<?= (int) $mhs['id'] ?>"
              style="background:#2980b9; color:white; padding:6px 10px; text-decoration:none; border-radius:4px;">
              Edit
            </a>

            <a href="pages/hapus_mahasiswa.php?id=<?= (int) $mhs['id'] ?>"
              onclick="return confirm('Yakin ingin menghapus data mahasiswa ini?')"
              style="background:#c0392b; color:white; padding:6px 10px; text-decoration:none; border-radius:4px; margin-left:4px;">
              Hapus
            </a>
          </td>
        </tr>
      <?php endwhile; ?>

    <?php else: ?>
      <tr>
        <td colspan="6" style="padding:10px; border:1px solid #ddd; text-align:center;">
          Belum ada data mahasiswa.
        </td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

<?php mysqli_free_result($query); ?>
