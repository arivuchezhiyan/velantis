<?php
session_start();
require_once 'secure/db_connect.php';

header('Content-Type: application/json');

// Check for email in either POST or REQUEST, but prefer POST
$email = trim($_POST['email'] ?? $_REQUEST['email'] ?? '');

// Fallback: Check raw input (sometimes needed for certain AJAX/Server setups)
$rawInput = file_get_contents('php://input');
if (empty($email)) {
    if (!empty($rawInput)) {
        $decoded = json_decode($rawInput, true);
        $email = trim($decoded['email'] ?? '');
    }
}

if (empty($email)) {
    echo json_encode(['status' => 'error', 'message' => "Email address is required."]);
    exit;
}

if (!empty($email)) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Valid email address is required.']);
        exit;
    }

    // Generate 6-digit OTP
    $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $expiry = time() + 300; // 5 minutes

    // Store in session
    $_SESSION['signup_otp'] = $otp;
    $_SESSION['signup_otp_email'] = $email;
    $_SESSION['signup_otp_expiry'] = $expiry;

    // Send via Apps Script
    $notif_data = [
        'action' => 'otp_verification',
        'email' => $email,
        'otp' => $otp
    ];

    if (send_apps_script_notification($notif_data)) {
        echo json_encode(['status' => 'success', 'message' => 'OTP sent successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to send OTP. Please try again.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Email address is required.']);
}
?>
