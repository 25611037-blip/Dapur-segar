<?php
require_once __DIR__ . '/config.php';
include __DIR__ . '/includes/header.php';

$status = $_GET['status'] ?? '';
$produkList = [
    ['nama' => 'Paket Sayur Sop Segar', 'harga' => 'Rp15.000', 'stok' => 'Tersedia'],
    ['nama' => 'Bumbu Racik Harian', 'harga' => 'Rp12.000', 'stok' => 'Tersedia'],
    ['nama' => 'Ayam Kampung Potong', 'harga' => 'Rp45.000', 'stok' => 'Terbatas'],
];
?>
<main class="container py-4">
  <?php if ($status === 'ok'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      Pesanan berhasil dikirim dan diteruskan ke Google Spreadsheet.
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php elseif ($status === 'err'): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      Pesanan gagal dikirim. Periksa isian form atau konfigurasi <code>APPS_SCRIPT_URL</code>.
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <header class="masthead mb-4">
    <span class="lencana">Sosrowijayan &bull; Bahan Masakan Harian</span>
    <h1>Belanja Segar, Rekap Otomatis</h1>
    <p class="mb-3">Katalog bahan segar, estimasi harga, lokasi lapak, dan form pemesanan terintegrasi Google Spreadsheet.</p>
    <a href="#pesan" class="btn btn-y">Pesan Sekarang</a>
  </header>

  <section id="katalog">
    <h2 class="h4 mb-3">Katalog Pilihan</h2>
    <div class="row g-3">
      <?php foreach ($produkList as $item): ?>
        <div class="col-md-4">
          <div class="kartu h-100">
            <h3 class="h6 mb-1"><?= htmlspecialchars($item['nama']) ?></h3>
            <p class="fw-bold text-success mb-1"><?= htmlspecialchars($item['harga']) ?></p>
            <span class="badge text-bg-light border"><?= htmlspecialchars($item['stok']) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="lokasi">
    <div class="kartu">
      <h2 class="h4 mb-2">Lokasi Lapak</h2>
      <p class="mb-2">Kawasan Sosrowijayan, Yogyakarta &mdash; buka setiap hari 06.00&ndash;18.00 WIB.</p>
      <div class="ratio ratio-21x9 rounded overflow-hidden">
        <iframe
          src="https://www.openstreetmap.org/export/embed.html?bbox=110.359%2C-7.795%2C110.369%2C-7.788&amp;layer=mapnik"
          title="Peta Sosrowijayan"
          loading="lazy"></iframe>
      </div>
    </div>
  </section>

  <section id="pesan">
    <div class="kartu">
      <h2 class="h4 mb-3">Form Pemesanan</h2>
      <form action="proses.php" method="POST" class="row g-3">
        <input type="hidden" name="action" value="create_order">
        <div class="col-md-6">
          <label class="form-label" for="nama">Nama Pembeli</label>
          <input type="text" class="form-control" id="nama" name="nama" required placeholder="Contoh: Rina">
        </div>
        <div class="col-md-6">
          <label class="form-label" for="wa">No. WhatsApp</label>
          <input type="text" class="form-control" id="wa" name="wa" placeholder="08xxxxxxxxxx">
        </div>
        <div class="col-md-8">
          <label class="form-label" for="produk">Bahan / Paket</label>
          <select class="form-select" id="produk" name="produk" required>
            <?php foreach ($produkList as $item): ?>
              <option value="<?= htmlspecialchars($item['nama']) ?>">
                <?= htmlspecialchars($item['nama']) ?> (<?= htmlspecialchars($item['harga']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label" for="jumlah">Jumlah</label>
          <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" value="1" required>
        </div>
        <div class="col-12">
          <label class="form-label" for="catatan">Catatan Lokasi / Pengiriman</label>
          <textarea class="form-control" id="catatan" name="catatan" rows="2" placeholder="Patokan gang atau jam ambil"></textarea>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-g">Kirim Pesanan</button>
        </div>
      </form>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
