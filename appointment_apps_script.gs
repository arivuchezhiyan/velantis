/**
 * Velantis Dermatology - APPOINTMENT FORM HANDLER
 * 1. Saves every appointment to a Google Sheet
 * 2. Sends a professional Blue & Light Blue themed email notification to the admins
 * 
 * Instructions:
 * 1. Open Google Sheets (sheets.new)
 * 2. Go to Extensions -> Apps Script
 * 3. Replace the existing code with this content
 * 4. Configure your TO_EMAIL and CC_EMAILS in lines 64-65
 * 5. Click 'Deploy' -> 'New Deployment' -> Web App -> Execute as 'Me' -> Access 'Anyone'
 */

function doPost(e) {
  try {
    // 1. EXTRACT DATA FROM FORM (Matching name attributes in book-appointment.php)
    var fullname        = (e.parameter['fullname'] || "N/A").trim();
    var phone           = (e.parameter['phone'] || "N/A").trim();
    var concern         = (e.parameter['concern'] || "N/A").trim();
    var appointmentDate = (e.parameter['appointment_date'] || "N/A").trim();
    var appointmentTime = (e.parameter['appointment_time'] || "N/A").trim();
    var timestamp       = Utilities.formatDate(new Date(), "Asia/Kolkata", "dd MMM yyyy, hh:mm a");

    // BASIC VALIDATION
    if (!fullname || fullname === "N/A" || !phone || phone === "N/A") {
      return ContentService.createTextOutput("Error: Missing Name or Phone").setMimeType(ContentService.MimeType.TEXT);
    }

    // --- PART A: SAVE TO GOOGLE SHEET (DISABLED) ---
    // Google Sheet saving has been disabled as per requirements.
    // Leads are now stored in the MySQL database via save-appointment.php.

    // --- PART B: SEND PROFESSIONAL EMAIL ---
    // Using Velantis Dermatology Theme Colors: Blue (#2d4df5) and Light Blue (#59b7ff)
    var emailBody =
      '<div style="font-family:Arial,sans-serif;background:#f4f6f8;padding:20px;">' +
      '<div style="max-width:600px;margin:auto;background:#fff;padding:25px;border-radius:12px;border-top:5px solid #2d4df5;box-shadow: 0 4px 10px rgba(0,0,0,0.1);">' +
      '<div style="text-align:center;margin-bottom:20px;">' +
      '<h2 style="color:#1d2746;margin:0;font-size:24px;">🩺 Velantis Dermatology - New Appointment Booking</h2>' +
      '</div>' +
      '<hr style="border:0;border-top:1px solid #eee;margin-bottom:20px;">' +
      '<table style="width:100%;border-collapse:collapse;">' +
      row("Patient Name", fullname) +
      row("Phone Number", phone) +
      row("Concern/Service", concern) +
      row("Preferred Date", appointmentDate) +
      row("Preferred Time", appointmentTime) +
      '</table>' +
      '<div style="margin-top:30px;padding-top:15px;border-top:1px solid #eee;text-align:center;">' +
      '<p style="font-size:12px;color:#999;">Submitted via Velantis Dermatology Booking Page on: ' + timestamp + '</p>' +
      '</div>' +
      '</div></div>';

    // Target email configurations
    var TO_EMAIL = "info@velantisdermatology.com"; 
    var CC_EMAILS = "";

    MailApp.sendEmail({
      to:       TO_EMAIL,
      cc:       CC_EMAILS,
      subject:  "New Appointment Request: " + fullname + " - " + concern,
      htmlBody: emailBody,
      name:     "Velantis Dermatology"
    });

    return ContentService.createTextOutput("OK").setMimeType(ContentService.MimeType.TEXT);

  } catch (err) {
    return ContentService.createTextOutput("Error: " + err.toString()).setMimeType(ContentService.MimeType.TEXT);
  }
}

// Helper function for email rows
function row(label, value) {
  return "<tr>" +
    "<td style='padding:12px 10px;border-bottom:1px solid #eee;font-weight:bold;color:#444;width:40%;font-size:14px;'>" + label + "</td>" +
    "<td style='padding:12px 10px;border-bottom:1px solid #eee;color:#222;font-size:14px;'>" + (value || "—") + "</td>" +
    "</tr>";
}
