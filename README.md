# Dapur Segar (PHP + Panel Admin)

Versi dengan 2 peran:
- **Pembeli (`index.php`):** katalog, peta lokasi, dan form pemesanan (`action=create_order`).
- **Admin (`admin.php`):** login berbasis session, tabel rekap pesanan dari Google Spreadsheet (`doGet`), dan ubah status pesanan (`action=update_status`).

## Header Kolom Google Spreadsheet (Baris 1)
`Timestamp` | `Nama` | `WA` | `Produk` | `Jumlah` | `Catatan` | `Status`

## Environment Variables di Railway (Disarankan)
- `APPS_SCRIPT_URL` — URL Web App `/exec` hasil deploy `apps-script/Code.gs`
- `ADMIN_USER` — username admin (default: `admin`)
- `ADMIN_DEFAULT_PASS` atau `ADMIN_PASS_HASH` — password/hash admin
