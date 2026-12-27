<?php
// Konfigurasi aplikasi Dapur Segar
define('SITE_NAME', 'Dapur Segar');
define('APPS_SCRIPT_URL', getenv('APPS_SCRIPT_URL') ?: 'https://script.google.com/macros/s/AKfycbyHLf-gnnen_fO5y8K2wupsC8SCUa6Xakh5bBRS_MlhtfiyDFss9n98VXEjZQTdGQnE/exec');
define('APPS_SCRIPT_READ_URL', getenv('APPS_SCRIPT_READ_URL') ?: APPS_SCRIPT_URL);

// Set ADMIN_PASS_HASH di Environment Variables Railway (hasil password_hash()).
// Jika kosong, gunakan ADMIN_DEFAULT_PASS untuk uji coba lokal.
define('ADMIN_USER', getenv('ADMIN_USER') ?: 'admin');
define('ADMIN_PASS_HASH', getenv('ADMIN_PASS_HASH') ?: '');
define('ADMIN_DEFAULT_PASS', getenv('ADMIN_DEFAULT_PASS') ?: 'dapursegar123');

function dapur_verify_admin_password(string $password): bool {
    if (ADMIN_PASS_HASH !== '') {
        return password_verify($password, ADMIN_PASS_HASH);
    }
    return hash_equals(ADMIN_DEFAULT_PASS, $password);
}
