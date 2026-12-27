<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function dapur_post_apps_script(array $payload): bool {
    if (strpos(APPS_SCRIPT_URL, 'ISI_DEPLOYMENT_ID') !== false) {
        return false;
    }
    $ch = curl_init(APPS_SCRIPT_URL);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 15,
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($response !== false && $httpCode >= 200 && $httpCode < 300);
}

$action = $_POST['action'] ?? 'create_order';

if ($action === 'login') {
    $user = trim($_POST['username'] ?? '');
    $pass = (string) ($_POST['password'] ?? '');
    if (hash_equals(ADMIN_USER, $user) && dapur_verify_admin_password($pass)) {
        session_regenerate_id(true);
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_user'] = $user;
        header('Location: admin.php?status=login_ok');
    } else {
        header('Location: admin.php?status=login_err');
    }
    exit;
}

if ($action === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    header('Location: admin.php?status=logged_out');
    exit;
}

if ($action === 'update_status') {
    if (empty($_SESSION['is_admin'])) {
        header('Location: admin.php?status=auth_err');
        exit;
    }
    $rowIndex = (int) ($_POST['row_index'] ?? 0);
    $statusBaru = trim($_POST['status_pesanan'] ?? '');
    $allowed = ['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'];
    if ($rowIndex < 2 || !in_array($statusBaru, $allowed, true)) {
        header('Location: admin.php?status=update_err');
        exit;
    }
    $ok = dapur_post_apps_script([
        'action'    => 'update_status',
        'rowIndex'  => $rowIndex,
        'status'    => $statusBaru,
    ]);
    header('Location: admin.php?status=' . ($ok ? 'update_ok' : 'update_err'));
    exit;
}

// Default: create_order (publik)
$payload = [
    'action'  => 'create_order',
    'nama'    => trim($_POST['nama'] ?? ''),
    'wa'      => trim($_POST['wa'] ?? ''),
    'produk'  => trim($_POST['produk'] ?? ''),
    'jumlah'  => max(1, (int) ($_POST['jumlah'] ?? 1)),
    'catatan' => trim($_POST['catatan'] ?? ''),
    'status'  => 'Menunggu',
];

if ($payload['nama'] === '' || $payload['produk'] === '') {
    header('Location: index.php?status=err');
    exit;
}

$ok = dapur_post_apps_script($payload);
header('Location: index.php?status=' . ($ok ? 'ok' : 'err'));
exit;
