<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal Akademik Kampus Nusantara</title>

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      color: #333;
      margin: 0;
    }

    header {
      background: #2c3e50;
      color: white;
      padding: 22px;
      text-align: center;
    }

    header h1 {
      margin: 0;
      font-size: 28px;
    }

    .user-info {
      margin-top: 10px;
      color: #1abc9c;
      font-size: 14px;
    }

    nav {
      background: #34495e;
      padding: 14px;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 22px;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: bold;
    }

    nav a:hover {
      color: #1abc9c;
    }

    .container {
      max-width: 1100px;
      margin: 30px auto;
      padding: 25px;
      background: white;
      border-radius: 8px;
      box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
      min-height: 300px;
    }

    footer {
      background: #2c3e50;
      color: white;
      text-align: center;
      padding: 16px;
      margin-top: 30px;
      font-size: 13px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    th,
    td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: left;
    }

    th {
      background: #2c3e50;
      color: white;
    }

    input,
    select,
    textarea {
      max-width: 100%;
    }

    @media (max-width: 600px) {
      header h1 {
        font-size: 22px;
      }

      nav {
        gap: 12px;
      }

      .container {
        margin: 15px;
        padding: 15px;
      }
    }
  </style>
</head>

<body>

  <header>
    <h1>Portal Akademik Kampus Nusantara</h1>

    <?php if (!empty($_SESSION['login_status'])): ?>
      <div class="user-info">
        Halo,
        <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong>
        (<?= htmlspecialchars($_SESSION['username']) ?>)
      </div>
    <?php endif; ?>
  </header>

  <nav>
    <a href="index.php?modul=beranda">Beranda</a>
    <a href="index.php?modul=profil">Profil Kampus</a>
    <a href="index.php?modul=kontak">Kontak</a>

    <?php if (!empty($_SESSION['login_status'])): ?>
      <a href="index.php?modul=mahasiswa">Data Mahasiswa</a>
      <a href="index.php?modul=logout" onclick="return confirm('Yakin ingin logout?')">
        Logout
      </a>
    <?php else: ?>
      <a href="index.php?modul=login">Login Admin</a>
    <?php endif; ?>
  </nav>

  <div class="container">