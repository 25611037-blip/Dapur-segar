<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config.php';
}
$isAdmin = !empty($_SESSION['is_admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars(SITE_NAME) ?> - Bahan Masakan Harian</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="css/styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNav">
  <div class="container">
    <a class="navbar-brand" href="index.php"><?= htmlspecialchars(SITE_NAME) ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto gap-lg-2 align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="index.php#katalog">Katalog</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#lokasi">Lokasi</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#pesan">Pemesanan</a></li>
        <li class="nav-item"><a class="nav-link" href="admin.php"><?= $isAdmin ? 'Panel Admin' : 'Admin' ?></a></li>
        <?php if ($isAdmin): ?>
          <li class="nav-item">
            <form action="proses.php" method="POST" class="d-inline">
              <input type="hidden" name="action" value="logout">
              <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
            </form>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
