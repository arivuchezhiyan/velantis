<?php
require_once __DIR__ . '/secure/auth.php';
require_login();
// user details from session
$current_user = $_SESSION['username'] ?? 'Admin';
$current_role = $_SESSION['role'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Velantisdermatology</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Bootstrap -->
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/admin.css">
    
    <!-- Global Form Validation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('input', function (e) {
                // Name validation: Letters and spaces only
                if (e.target.name === 'name' || e.target.id === 'name' || e.target.name === 'full_name' || e.target.id === 'full_name') {
                    e.target.value = e.target.value.replace(/[^a-zA-Z\s]/g, '');
                }
                
                // Phone validation: Numbers only, max 10 chars
                if (e.target.name === 'phone' || e.target.id === 'phone' || e.target.name === 'mobile' || e.target.id === 'mobile' || e.target.name === 'phone_number' || e.target.id === 'phone_number' || e.target.name === 'mobile_number' || e.target.id === 'mobile_number') {
                    e.target.value = e.target.value.replace(/[^0-9]/g, '');
                    if (e.target.value.length > 10) {
                        e.target.value = e.target.value.slice(0, 10);
                    }
                }
                // Email validation: Allow only valid email characters in real-time
                if (e.target.type === 'email' || e.target.name === 'email' || e.target.id === 'email' || e.target.name === 'username' || e.target.id === 'username') {
                    e.target.value = e.target.value.replace(/[^a-zA-Z0-9@._%+-]/g, '');
                }
            });

            // Email validation: Check format on blur for immediate feedback
            document.addEventListener('blur', function (e) {
                if (e.target.type === 'email' || e.target.name === 'email' || e.target.id === 'email' || e.target.name === 'username' || e.target.id === 'username') {
                    if (e.target.value && !e.target.checkValidity()) {
                        e.target.reportValidity();
                    }
                }
            }, true);
        });
    </script>
</head>
<body>

<!-- Mobile Toggle -->
<header class="main-header">
    <div class="header-left d-flex align-items-center">
        <button class="toggle-sidebar" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <h2>Dashboard</h2>
    </div>
    
    <div class="header-right">
        <div class="user-profile dropdown">
            <div class="text-end me-2 d-none d-sm-block">
                <div class="fw-bold"><?php echo htmlspecialchars($current_user); ?></div>
                <div class="text-muted small"><?php echo htmlspecialchars($current_role); ?></div>
            </div>
            <div class="user-avatar">
                <?php echo strtoupper(substr($current_user, 0, 1)); ?>
            </div>
        </div>
    </div>
</header>
