<?php
header('Content-Type: application/json');

// Include db connection (located in user-admin/secure/db_connect.php)
require_once 'user-admin/secure/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// Extract and sanitize parameters
$fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$concern = isset($_POST['concern']) ? trim($_POST['concern']) : '';
$appointment_date = isset($_POST['appointment_date']) ? trim($_POST['appointment_date']) : null;
$appointment_time = isset($_POST['appointment_time']) ? trim($_POST['appointment_time']) : '';

// Basic validation
if (empty($fullname) || empty($phone)) {
    echo json_encode(['status' => 'error', 'message' => 'Full Name and Phone Number are required.']);
    exit;
}

// Format the date if it's set
if (!empty($appointment_date)) {
    $date_formatted = date('Y-m-d', strtotime($appointment_date));
} else {
    $date_formatted = null;
}

// Map preferred session ('day' or 'evening') based on selected time
// 11:00 AM - 1:00 PM -> day
// 1:00 PM - 3:00 PM -> day
// 3:00 PM - 5:00 PM -> evening
// 5:00 PM - 8:00 PM -> evening
$preferred_session = 'day';
if (stripos($appointment_time, '3:00 PM') !== false || stripos($appointment_time, '5:00 PM') !== false) {
    $preferred_session = 'evening';
}

$message = "Preferred Time: " . $appointment_time;
$status = 'new';
$email = null; // Email is not provided in the appointment form

// Insert lead into appointments table
$stmt = $conn->prepare("INSERT INTO appointments (full_name, email, phone, specialty, appointment_date, preferred_session, message, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $fullname, $email, $phone, $concern, $date_formatted, $preferred_session, $message, $status);

if ($stmt->execute()) {
    $stmt->close();

    // Call Google Apps Script Web App for Email Notification
    $scriptURL = "https://script.google.com/macros/s/AKfycbzS5ioLZfQlM64ny90lRaeWd_SOTXGAAj9YNq0OAzXN2TcQxRPRKK8s60h09E9IyPfdiw/exec";

    $payload = [
        'fullname' => $fullname,
        'phone' => $phone,
        'concern' => $concern,
        'appointment_date' => $appointment_date,
        'appointment_time' => $appointment_time
    ];

    $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($payload),
            'follow_location' => 1,
            'timeout' => 10
        ]
    ];

    $context = stream_context_create($options);
    $result = @file_get_contents($scriptURL, false, $context);

    echo json_encode(['status' => 'success', 'message' => 'Appointment booked successfully.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to save appointment: ' . $conn->error]);
}
?>