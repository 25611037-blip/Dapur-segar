function doGet(e) {
  const sheet = SpreadsheetApp.getActiveSpreadsheet().getActiveSheet();
  const lastRow = sheet.getLastRow();
  const orders = [];

  if (lastRow >= 2) {
    const values = sheet.getRange(2, 1, lastRow - 1, 7).getValues();
    for (let i = 0; i < values.length; i++) {
      const r = values[i];
      orders.push({
        rowIndex: i + 2,
        timestamp: r[0] ? String(r[0]) : '',
        nama: r[1] ? String(r[1]) : '',
        wa: r[2] ? String(r[2]) : '',
        produk: r[3] ? String(r[3]) : '',
        jumlah: r[4] || 1,
        catatan: r[5] ? String(r[5]) : '',
        status: r[6] ? String(r[6]) : 'Menunggu'
      });
    }
  }

  return ContentService
    .createTextOutput(JSON.stringify({ ok: true, orders: orders }))
    .setMimeType(ContentService.MimeType.JSON);
}

function doPost(e) {
  const sheet = SpreadsheetApp.getActiveSpreadsheet().getActiveSheet();
  const data = JSON.parse((e && e.postData && e.postData.contents) ? e.postData.contents : '{}');
  const action = data.action || 'create_order';

  if (action === 'update_status') {
    const rowIndex = Number(data.rowIndex || 0);
    const status = String(data.status || 'Menunggu');
    if (rowIndex >= 2 && rowIndex <= sheet.getLastRow()) {
      sheet.getRange(rowIndex, 7).setValue(status);
      return ContentService
        .createTextOutput(JSON.stringify({ ok: true, updatedRow: rowIndex }))
        .setMimeType(ContentService.MimeType.JSON);
    }
    return ContentService
      .createTextOutput(JSON.stringify({ ok: false, error: 'Invalid rowIndex' }))
      .setMimeType(ContentService.MimeType.JSON);
  }

  sheet.appendRow([
    new Date(),
    data.nama || '',
    data.wa || '',
    data.produk || '',
    data.jumlah || 1,
    data.catatan || '',
    data.status || 'Menunggu'
  ]);

  return ContentService
    .createTextOutput(JSON.stringify({ ok: true }))
    .setMimeType(ContentService.MimeType.JSON);
}
