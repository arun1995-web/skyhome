/*
 * Saves Sky Home website enquiries in a Google Sheet, newest at the top, with the date and time.
 *
 * Setup (once):
 * 1. Create a Google Sheet (open sheets.new), then choose Extensions > Apps Script.
 * 2. Delete what is in Code.gs, paste this whole file in its place, and click Save.
 * 3. Click Deploy > New deployment, choose the type "Web app", and set
 *      Execute as: Me
 *      Who has access: Anyone
 *    Click Deploy and allow access when Google asks.
 * 4. Copy the Web app URL (it ends in /exec) into 'sheet_url' in includes/config.php.
 *
 * Keep that URL private: anyone who has it can add rows to the sheet.
 * If you change this script later (as when the Email column was added), paste the new version over
 * the old one, Save, then use Deploy > Manage deployments > Edit (pencil) > Version: New version > Deploy,
 * so the same URL keeps working.
 */
const SHEET_NAME = 'Enquiries';
const HEADERS = ['Date & time', 'Name', 'Phone', 'Email', 'Project', 'Message'];

// The website sends each enquiry here.
function doPost(e) {
  const p = (e && e.parameter) || {};
  const lock = LockService.getScriptLock();
  lock.waitLock(10000); // one enquiry at a time, so two arriving together can't overwrite each other
  try {
    const sheet = enquirySheet();
    sheet.insertRowBefore(2); // row 1 is the header, so the newest enquiry always goes in row 2
    sheet.getRange(2, 1, 1, HEADERS.length)
      .setValues([[new Date(), clean(p.name), clean(p.phone), clean(p.email), clean(p.project), clean(p.message)]])
      .setFontWeight('normal');
    sheet.getRange(2, 1).setNumberFormat('dd-mm-yyyy hh:mm am/pm');
  } finally {
    lock.releaseLock();
  }
  return ContentService.createTextOutput(JSON.stringify({ ok: true }))
    .setMimeType(ContentService.MimeType.JSON);
}

// The "Enquiries" tab. The first time, it takes over the empty first tab, sets India time
// and adds a bold header row that stays in place while you scroll.
function enquirySheet() {
  const book = SpreadsheetApp.getActiveSpreadsheet();
  let sheet = book.getSheetByName(SHEET_NAME);
  if (!sheet) {
    sheet = book.getSheets()[0];
    if (sheet.getLastRow() > 0) sheet = book.insertSheet(SHEET_NAME, 0);
    else sheet.setName(SHEET_NAME);
    book.setSpreadsheetTimeZone('Asia/Kolkata');
  }
  if (sheet.getLastRow() === 0) {
    sheet.getRange(1, 1, 1, HEADERS.length).setValues([HEADERS]).setFontWeight('bold');
    sheet.setFrozenRows(1);
  } else if (sheet.getRange(1, 4).getValue() === 'Project') {
    // A sheet made before the Email column existed: add it after Phone, once.
    // Inserting a whole column keeps every older enquiry lined up (their Email cell stays empty).
    sheet.insertColumnAfter(3);
    sheet.getRange(1, 4).setValue('Email').setFontWeight('bold');
  }
  return sheet;
}

// Keeps what visitors type as plain text: a value starting with = + - or @ would otherwise
// be read as a formula (and a phone number like +91 98765 43210 would be mangled).
function clean(value) {
  const text = String(value || '').slice(0, 2000);
  return /^[=+\-@]/.test(text) ? "'" + text : text;
}
