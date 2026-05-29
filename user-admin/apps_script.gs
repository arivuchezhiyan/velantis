/**
 * Google Apps Script for Monvex Partner Portal
 * Handles Signup Notifications and Partnership Applications with Attachments
 * 
 * Instructions:
 * 1. Open Google Sheets (sheets.new)
 * 2. Go to Extensions -> Apps Script
 * 3. Replace the existing code with this content
 * 4. Click 'Deploy' -> 'New Deployment' -> Web App -> Execute as 'Me' -> Access 'Anyone'
 */

function doPost(e) {
  try {
    let data;

    // Handle both JSON and URL-encoded (HTML form) input
    if (e.postData && e.postData.type === "application/json") {
      data = JSON.parse(e.postData.contents);
    } else if (e.parameter && Object.keys(e.parameter).length > 0) {
      data = e.parameter;
    } else if (e.postData && e.postData.contents) {
      try {
        data = JSON.parse(e.postData.contents);
      } catch (err) {
        data = e.parameter;
      }
    }

    // Common Extraction
    const name = data.name || "N/A";
    const email = data.email || "N/A";
    const phone = data.mobile_number || data.phone || data.phone_number || "N/A";
    const username = data.username || "N/A";
    const company = data.company_name || data.company || "N/A";
    const password = data.password || "N/A";
    const uiq_id = data.uiq_id || "N/A";
    const action = data.action || "signup";
    
    // Get timestamp localized to India
    const timestamp = new Date().toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' });

    // ============================================
    // 1. DATA PREPARATION (Admin Email Body)
    // ============================================
    const subjectPrefix = (action === "partnership") ? "Partnership Application" : "New Registration";
    const subjectAdmin = `[${subjectPrefix}] - ${name} (${uiq_id})`; 

    const adminHtmlBody = `
      <div style="font-family:Arial,sans-serif;background:#0f1c2e;padding:30px;text-align:center;">
        <div style="background:#ffffff;border-radius:10px;padding:25px;max-width:480px;margin:auto;box-shadow:0 10px 30px rgba(0,0,0,0.5);text-align:left;">
          <h2 style="color:#0f1c2e;margin-bottom:20px;text-align:center;border-bottom:2px solid #c29d59;padding-bottom:15px;">
            ${action === 'partnership' ? 'Partnership Application' : 'Partner Registration'}
          </h2>
          <table style="width:100%;text-align:left;font-size:15px;color:#333;border-collapse:collapse;">
            <tr style="background:#f9f9f9;"><td style="padding:10px;width:40%;"><strong>Full Name:</strong></td><td style="padding:10px;">${name}</td></tr>
            <tr><td style="padding:10px;"><strong>Phone:</strong></td><td style="padding:10px;">${phone}</td></tr>
            <tr style="background:#f9f9f9;"><td style="padding:10px;"><strong>Email:</strong></td><td style="padding:10px;">${email}</td></tr>
            <tr><td style="padding:10px;"><strong>Username:</strong></td><td style="padding:10px;">${username}</td></tr>
            <tr style="background:#f9f9f9;"><td style="padding:10px;"><strong>Company:</strong></td><td style="padding:10px;">${company}</td></tr>
            <tr><td style="padding:10px;"><strong>Unique ID:</strong></td><td style="padding:10px;font-weight:bold;color:#c29d59;">${uiq_id}</td></tr>
            ${action !== 'partnership' ? `<tr style="background:#f9f9f9;"><td style="padding:10px;"><strong>Password:</strong></td><td style="padding:10px;">${password}</td></tr>` : ''}
            <tr style="background:#f9f9f9;"><td style="padding:10px;"><strong>Submitted On:</strong></td><td style="padding:10px;font-size:13px;color:#666;">${timestamp}</td></tr>
          </table>
          
          ${action === 'partnership' ? `
            <div style="margin-top:20px;padding:15px;background:#fff9eb;border-left:4px solid #c29d59;font-size:14px;">
              <strong>Note:</strong> KYC Documents (Aadhar, PAN, GST) are attached to this email.
            </div>
          ` : ''}

          <hr style="margin:25px 0;border:none;border-top:1px solid #ddd;">
          <p style="font-size:12px;color:#777;text-align:center;">Sent via Monvex Partner Portal</p>
        </div>
      </div>
    `;

    // Process Attachments (for Partnership)
    const emailAttachments = [];
    if (action === "partnership" && data.files && Array.isArray(data.files)) {
      data.files.forEach(file => {
        if (file.base64 && file.filename) {
          try {
            // Remove data:image/png;base64, prefix if present
            const base64Data = file.base64.split(',')[1] || file.base64;
            const blob = Utilities.newBlob(Utilities.base64Decode(base64Data), file.mimeType || 'application/octet-stream', file.filename);
            emailAttachments.push(blob);
          } catch (e) {
            console.error("Failed to process attachment: " + file.filename);
          }
        }
      });
    }

    // ============================================
    // 2. SEND ADMIN NOTIFICATION
    // ============================================
    if (action !== "reset_password") {
      MailApp.sendEmail({
        to: "akshayaa@kay.org.in,noor.mohamed@kay.org.in",
        cc: "swetha.m@kaymultimedia.in",
        subject: subjectAdmin,
        htmlBody: adminHtmlBody,
        attachments: emailAttachments
      });
    }

    // ============================================
    // 3. USER EMAILS (Welcome or Reset)
    // ============================================
    if (email && email !== "N/A" && email.includes("@")) {
      let userSubject, userBody;

      if (action === "reset_password") {
        const resetLink = data.reset_link || "#";
        userSubject = "Reset Your Monvex Password";
        userBody = `
          <div style="font-family:Arial,sans-serif;background:#0A192F;padding:40px;text-align:center;">
            <div style="background:#ffffff;border-radius:20px;padding:40px;max-width:500px;margin:auto;box-shadow:0 15px 40px rgba(0,0,0,0.2);text-align:left;">
              <h2 style="color:#0A192F;margin-top:0;border-bottom:3px solid #B88E44;padding-bottom:15px;display:inline-block;">Password Reset Request</h2>
              <p style="color:#555;font-size:16px;line-height:1.6;margin-top:25px;">Hello <strong>${name}</strong>,</p>
              <p style="color:#555;font-size:16px;line-height:1.6;">We received a request to reset your Monvex Partner Portal password. Click the button below to choose a new password:</p>
              <div style="text-align:center;margin:40px 0;">
                <a href="${resetLink}" style="background:linear-gradient(135deg, #B88E44 0%, #8A6D3B 100%);color:#fff;text-decoration:none;padding:15px 35px;border-radius:12px;font-weight:700;font-size:16px;box-shadow:0 5px 15px rgba(184,142,68,0.4);display:inline-block;">Reset Password</a>
              </div>
              <p style="color:#777;font-size:14px;line-height:1.6;"><strong>Note:</strong> This link will expire in 2 hours for security reasons. If you didn't request this, you can safely ignore this email.</p>
              <hr style="margin:30px 0;border:none;border-top:1px solid #f0f0f0;">
              <p style="font-size:12px;color:#bbb;text-align:center;">Velantisdermatology Solutions</p>
            </div>
          </div>
        `;
      } else if (action === "otp_verification") {
        const otpCode = data.otp || "000000";
        userSubject = `${otpCode} is your Monvex Verification Code`;
        userBody = `
          <div style="font-family:Arial,sans-serif;background:#0A192F;padding:40px;text-align:center;">
            <div style="background:#ffffff;border-radius:20px;padding:40px;max-width:500px;margin:auto;box-shadow:0 15px 40px rgba(0,0,0,0.2);text-align:left;">
              <h2 style="color:#0A192F;margin-top:0;border-bottom:3px solid #B88E44;padding-bottom:15px;display:inline-block;">Email Verification</h2>
              <p style="color:#555;font-size:16px;line-height:1.6;margin-top:25px;">Hello,</p>
              <p style="color:#555;font-size:16px;line-height:1.6;">Use the following code to verify your identity and complete your registration on Monvex Partner Portal:</p>
              <div style="text-align:center;margin:30px 0;">
                <div style="background:#f8f9fa;border:2px dashed #B88E44;padding:20px;font-size:32px;font-weight:700;letter-spacing:10px;color:#0A192F;display:inline-block;border-radius:12px;">
                  ${otpCode}
                </div>
              </div>
              <p style="color:#777;font-size:13px;line-height:1.6;"><strong>Security Note:</strong> This code is valid for 5 minutes. Do not share this code with anyone.</p>
              <hr style="margin:30px 0;border:none;border-top:1px solid #f0f0f0;">
              <p style="font-size:12px;color:#bbb;text-align:center;">Velantisdermatology Solutions</p>
            </div>
          </div>
        `;
      } else if (action === 'partnership') {
        userSubject = "Documents Successfully Submitted - Monvex";
        userBody = `
          <div style="font-family:Arial,sans-serif;background:#0A192F;padding:40px;text-align:center;">
            <div style="background:#ffffff;border-radius:20px;padding:40px;max-width:550px;margin:auto;box-shadow:0 15px 40px rgba(0,0,0,0.2);text-align:left;">
              <h2 style="color:#0A192F;margin-top:0;border-bottom:3px solid #B88E44;padding-bottom:15px;display:inline-block;">Documents Submitted Successfully</h2>
              <p style="color:#555;font-size:16px;line-height:1.6;margin-top:25px;">Hello <strong>${name}</strong>,</p>
              <p style="color:#555;font-size:16px;line-height:1.6;">Your partnership documents have been received successfully. Our team will review them and contact you shortly regarding the next steps.</p>
              
              <div style="background:#f8f9fa;border-radius:12px;padding:20px;margin:25px 0;border-left:4px solid #B88E44;">
                <h4 style="margin:0 0 15px 0;color:#0A192F;">Download Your Documents:</h4>
                <div style="margin-top:10px;">
                  ${data.aadhar_url ? `<a href="${data.aadhar_url}" style="background:#0A192F;color:#fff;text-decoration:none;padding:10px 15px;border-radius:8px;font-size:13px;display:inline-block;margin-right:5px;margin-bottom:5px;">Aadhar Card</a>` : ''}
                  ${data.pan_url ? `<a href="${data.pan_url}" style="background:#0A192F;color:#fff;text-decoration:none;padding:10px 15px;border-radius:8px;font-size:13px;display:inline-block;margin-right:5px;margin-bottom:5px;">PAN Card</a>` : ''}
                  ${data.gst_url ? `<a href="${data.gst_url}" style="background:#0A192F;color:#fff;text-decoration:none;padding:10px 15px;border-radius:8px;font-size:13px;display:inline-block;margin-right:5px;margin-bottom:5px;">GST Document</a>` : ''}
                </div>
              </div>

              <p style="color:#777;font-size:13px;line-height:1.6;"><strong>Security Note:</strong> We have also attached your documents to this email for your records.</p>
              <hr style="margin:30px 0;border:none;border-top:1px solid #f0f0f0;">
              <p style="font-size:12px;color:#bbb;text-align:center;">Velantisdermatology Solutions</p>
            </div>
          </div>
        `;
      } else {
        userSubject = "Welcome to Monvex Partner Network!";
        userBody = `
          <div style="font-family:Arial,sans-serif;background:#f4f4f4;padding:30px;color:#333;">
            <div style="background:#ffffff;border-radius:10px;padding:30px;max-width:550px;margin:auto;box-shadow:0 5px 15px rgba(0,0,0,0.05);border-top:4px solid #c29d59;">
              <h2 style="color:#0f1c2e;margin-top:0;">Hello ${name},</h2>
              <p>✅ Your registration has been received successfully.</p>
              <p>Our team will review the details and provide an update within 1-2 business days.</p>
              <div style="background:#f9f9f9;padding:15px;border-left:3px solid #c29d59;margin:20px 0;font-size:14px;">
                <strong>Status:</strong> Processing / Under Review
              </div>
              <p style="color:#777;font-size:13px;">Submitted on: ${timestamp}</p>
              <br>
              <p>Best regards,<br><strong>The Monvex Team</strong></p>
            </div>
          </div>
        `;
      }
      MailApp.sendEmail({
        to: email,
        subject: userSubject,
        htmlBody: userBody,
        attachments: action === 'partnership' ? emailAttachments : []
      });
    }

    return ContentService
      .createTextOutput(JSON.stringify({ status: "success" }))
      .setMimeType(ContentService.MimeType.JSON);

  } catch (err) {
    return ContentService
      .createTextOutput(JSON.stringify({ status: "error", message: err.message }))
      .setMimeType(ContentService.MimeType.JSON);
  }
}
