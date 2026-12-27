<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config.php';
include __DIR__ . '/includes/header.php';

$isAdmin = !empty($_SESSION['is_admin']);
$status = $_GET['status'] ?? '';
$orders = [];
$fetchError = '';

if ($isAdmin) {
    if (strpos(APPS_SCRIPT_READ_URL, 'ISI_DEPLOYMENT_ID') !== false) {
        $fetchError = 'APPS_SCRIPT_URL belum diatur. Isi di config.php atau Environment Variables Railway.';
    } else {
        $ch = curl_init(APPS_SCRIPT_READ_URL . (strpos(APPS_SCRIPT_READ_URL, '?') === false ? '?action=list' : '&action=list'));
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 15,
        ]);
        $raw = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($raw === false || $code < 200 || $code >= 300) {
            $fetchError = 'Gagal mengambil data pesanan dari Google Apps Script.';
        } else {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && isset($decoded['orders']) && is_array($decoded['orders'])) {
                $orders = $decoded['orders'];
            } else {
                $fetchError = 'Format respons Apps Script tidak sesuai (pastikan doGet mengembalikan {"orders":[...]}).';
            }
        }
    }
}
?>
<main class="container py-4">
  <?php if ($status === 'login_err'): ?>
    <div class="alert alert-danger">Username atau password admin salah.</div>
  <?php elseif ($status === 'auth_err'): ?>
    <div class="alert alert-warning">Silakan login sebagai admin terlebih dahulu.</div>
  <?php elseif ($status === 'update_ok'): ?>
    <div class="alert alert-success">Status pesanan berhasil diperbarui di Google Spreadsheet.</div>
  <?php elseif ($status === 'update_err'): ?>
    <div class="alert alert-danger">Gagal memperbarui status pesanan.</div>
  <?php elseif ($status === 'logged_out'): ?>
    <div class="alert alert-info">Anda telah keluar dari panel admin.</div>
  <?php endif; ?>

  <?php if (!$isAdmin): ?>
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="kartu">
          <h1 class="h4 mb-3">Login Admin Dapur Segar</h1>
          <form action="proses.php" method="POST" class="row g-3">
            <input type="hidden" name="action" value="login">
            <div class="col-12">
              <label class="form-label" for="username">Username</label>
              <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="col-12">
              <label class="form-label" for="password">Password</label>
              <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-g w-100">Masuk</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h1 class="h4 mb-0">Panel Admin Pesanan</h1>
        <small class="text-muted">Login sebagai: <?= htmlspecialchars($_SESSION['admin_user'] ?? ADMIN_USER) ?></small>
      </div>
      <a href="admin.php" class="btn btn-sm btn-outline-secondary">Refresh Data</a>
    </div>

    <div class="kartu">
      <?php if ($fetchError !== ''): ?>
        <div class="alert alert-warning mb-0"><?= htmlspecialchars($fetchError) ?></div>
      <?php elseif (empty($orders)): ?>
        <p class="mb-0 text-muted">Belum ada data pesanan di Spreadsheet.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-striped align-middle mb-0">
            <thead>
              <tr>
                <th>Row</th>
                <th>Waktu</th>
                <th>Nama</th>
                <th>WA</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Catatan</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($orders as $row): ?>
                <?php $currStatus = $row['status'] ?? 'Menunggu'; ?>
                <tr>
                  <td><?= (int) ($row['rowIndex'] ?? 0) ?></td>
                  <td><?= htmlspecialchars($row['timestamp'] ?? '') ?></td>
                  <td><?= htmlspecialchars($row['nama'] ?? '') ?></td>
                  <td><?= htmlspecialchars($row['wa'] ?? '') ?></td>
                  <td><?= htmlspecialchars($row['produk'] ?? '') ?></td>
                  <td><?= (int) ($row['jumlah'] ?? 1) ?></td>
                  <td><?= htmlspecialchars($row['catatan'] ?? '') ?></td>
                  <td><span class="badge text-bg-secondary"><?= htmlspecialchars($currStatus) ?></span></td>
                  <td>
                    <form action="proses.php" method="POST" class="d-flex gap-1">
                      <input type="hidden" name="action" value="update_status">
                      <input type="hidden" name="row_index" value="<?= (int) ($row['rowIndex'] ?? 0) ?>">
                      <select name="status_pesanan" class="form-select form-select-sm" style="width:auto">
                        <?php foreach (['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'] as $opt): ?>
                          <option value="<?= $opt ?>" <?= $currStatus === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                        <?php endforeach; ?>
                      </select>
                      <button type="submit" class="btn btn-sm btn-g">Simpan</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
