<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once 'secure/db_connect.php';

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if (isset($_SESSION['signup_success'])) {
    $success = $_SESSION['signup_success'];
    unset($_SESSION['signup_success']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'login';

    if ($action === 'login') {
        $identifier = trim($_POST['identifier']); // username, email, or mobile
        $password = $_POST['password'];

        // Search by username, email, or mobile_number
        $stmt = $conn->prepare("SELECT id, username, email, password, role FROM users WHERE username = ? OR email = ? OR mobile_number = ?");
        if ($stmt) {
            $stmt->bind_param("sss", $identifier, $identifier, $identifier);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                if (password_verify($password, $row['password']) || $password === $row['password']) {
                    // Re-hash if it was plain text
                    if ($password === $row['password'] && !password_get_info($row['password'])['algo']) {
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $upd = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                        $upd->bind_param("si", $newHash, $row['id']);
                        $upd->execute();
                    }

                    session_regenerate_id(true);
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['email'] = $row['email'];
                    $_SESSION['role'] = $row['role'];

                    $update_stmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                    $update_stmt->bind_param("i", $row['id']);
                    $update_stmt->execute();
                    $update_stmt->close();

                    header('Location: dashboard.php');
                    exit;
                } else {
                    $error = "Invalid credentials";
                }
            } else {
                $error = "Invalid credentials";
            }
            $stmt->close();
        } else {
            $error = "Database error";
        }
    } elseif ($action === 'signup') {
        $name = trim($_POST['name']);
        $mobile = trim($_POST['mobile_number']);
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $company = trim($_POST['company_name']);
        $password = $_POST['password'];
        $user_otp = trim($_POST['otp'] ?? '');
        $role = 'User'; // Default role for registrations from this page

        // --- OTP VERIFICATION ---
        $otp_verified = false;
        if (isset($_SESSION['signup_otp']) && isset($_SESSION['signup_otp_email']) && isset($_SESSION['signup_otp_expiry'])) {
            if ($_SESSION['signup_otp_email'] === $email && $_SESSION['signup_otp'] === $user_otp) {
                if (time() <= $_SESSION['signup_otp_expiry']) {
                    $otp_verified = true;
                } else {
                    $error = "OTP has expired. Please request a new one.";
                }
            } else {
                $error = "Invalid OTP. Please check your email and try again.";
            }
        } else {
            $error = "Please verify your email via OTP first.";
        }

        // Check if username or email or mobile already exists
        if ($otp_verified) {
            $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ? OR mobile_number = ?");
            $check_stmt->bind_param("sss", $username, $email, $mobile);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();

            if ($check_result->num_rows > 0) {
                $error = "Username, Email, or Mobile Number already exists";
            } else {
                // Proceed with registration...
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $uiq_id = generate_uiq_id($conn);
                $insert_stmt = $conn->prepare("INSERT INTO users (name, mobile_number, username, email, company_name, password, role, uiq_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $insert_stmt->bind_param("ssssssss", $name, $mobile, $username, $email, $company, $hashed_password, $role, $uiq_id);

                if ($insert_stmt->execute()) {
                    unset($_SESSION['signup_otp']);
                    unset($_SESSION['signup_otp_email']);
                    unset($_SESSION['signup_otp_expiry']);
                    
                    $new_user_id = $insert_stmt->insert_id;
                    // --- Auto-Create Partnership Application ---
                    $part_stmt = $conn->prepare("INSERT INTO partnership_details (user_id, uiq_id, name, phone_number, company_name, status) VALUES (?, ?, ?, ?, ?, 'pending')");
                    $part_stmt->bind_param("issss", $new_user_id, $uiq_id, $name, $mobile, $company);
                    $part_stmt->execute();
                    $part_stmt->close();

                    // --- Send Notification via PHP ---
                    $notif_data = [
                        'action' => 'signup',
                        'name' => $name,
                        'email' => $email,
                        'mobile_number' => $mobile,
                        'username' => $username,
                        'company_name' => $company,
                        'password' => $password,
                        'uiq_id' => $uiq_id
                    ];
                    send_apps_script_notification($notif_data);

                    $_SESSION['signup_success'] = "Registration successful! Your Unique ID is " . $uiq_id . ". You can now login.";
                    header("Location: login.php?signup=success");
                    exit;
                } else {
                    $error = "Registration failed: " . $conn->error;
                }
                $insert_stmt->close();
            }
            $check_stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Auth - Velantisdermatology</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/login.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .auth-tabs {
            display: flex;
            background: #f1f1f1;
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 25px;
            position: relative;
            height: 48px;
            align-items: center;
        }

        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 8px;
            cursor: pointer;
            font-weight: 600;
            color: #666;
            z-index: 1;
            transition: color 0.3s;
            border-radius: 8px;
        }

        .auth-tab.active {
            color: white;
        }

        .auth-slider {
            position: absolute;
            width: calc(50% - 4px);
            height: calc(100% - 8px);
            background: var(--primary-color);
            border-radius: 10px;
            transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            left: 4px;
        }

        .signup-form {
            display: none;
        }

        .login-card {
            max-width: 450px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 480px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="login-bg">
        <div class="login-card">
            <h4><i class="fas fa-user-shield me-2"></i> Admin Portal</h4>

            <!-- <div class="auth-tabs">
                <div class="auth-slider" id="slider"></div>
                <div class="auth-tab active" onclick="switchTab('login')">Login</div>
                <div class="auth-tab" onclick="switchTab('signup')">Sign Up</div>
            </div> -->

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-1"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"
                    style="background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <i class="fas fa-check-circle me-1"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" action="" id="loginForm" class="login-form">
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label for="identifier">Username / Email / Phone</label>
                    <input type="text" class="form-control" id="identifier" name="identifier" required
                        placeholder="Enter username, email or phone">
                </div>
                <div class="form-group mb-2">
                    <label for="login-password">Password</label>
                    <input type="password" class="form-control" id="login-password" name="password" required
                        placeholder="Enter password">
                </div>
                <div style="text-align: right; margin-bottom: 35px;">
                    <a href="forgot-password.php" class="text-gold small fw-bold text-decoration-none hover-underline">
                        Forgot Password?
                    </a>
                </div>
                <button type="submit" class="btn btn-primary">
                    Sign In <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>

            <!-- Signup Form -->
            <form method="POST" action="" id="signupForm" class="signup-form mt-3"
                onsubmit="let btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerHTML = '<i class=\'fas fa-spinner fa-spin me-2\'></i> Registering...'; return true;">
                <input type="hidden" name="action" value="signup">

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" required placeholder="Full Name"
                            pattern="[a-zA-Z\s]+" title="Name should only contain letters and spaces">
                    </div>
                    <div class="form-group">
                        <label for="mobile_number">Mobile Number</label>
                        <input type="tel" class="form-control" id="mobile_number" name="mobile_number" required
                            placeholder="Phone No." pattern="[0-9]{10}" maxlength="10" 
                            title="Phone number should contain exactly 10 digits">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="email" class="form-control" id="username" name="username" required
                            placeholder="Email as Username"
                            pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                            title="Please enter a valid email address">
                    </div>
                    <div class="form-group mb-3">
                        <label for="email">Email</label>
                        <div class="input-group">
                            <input type="email" class="form-control" id="email" name="email" required
                                placeholder="Email Address"
                                pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                                title="Please enter a valid email address">
                            <button class="btn-send-otp" type="button" id="sendOtpBtn">
                                Send OTP
                            </button>
                        </div>
                    </div>
                </div>

                <!-- OTP Input Field (Initially Hidden) -->
                <div class="form-group mb-3 mt-4" id="otpGroup" style="display: none;">
                    <label for="otp" class="fw-bold text-primary">Verification Code (OTP)</label>
                    <input type="text" class="form-control border-primary" id="otp" name="otp" 
                        placeholder="Enter 6-digit code received via email" maxlength="6" style="letter-spacing: 5px; text-align: center; font-weight: 700;">
                    <div id="otpTimer" class="small mt-3 text-muted text-center"></div>
                </div>

                <div class="form-group">
                    <label for="company_name">Company Name</label>
                    <input type="text" class="form-control" id="company_name" name="company_name" required
                        placeholder="Your Company Name">
                </div>

                <div class="form-group">
                    <label for="signup-password">Password</label>
                    <input type="password" class="form-control" id="signup-password" name="password" required
                        placeholder="Create Password">
                </div>

                <button type="submit" class="btn btn-primary">
                    Register Now <i class="fas fa-user-plus ms-2"></i>
                </button>
            </form>

            <div style="text-align: center; margin-top: 2rem; font-size: 0.85rem; color: #6c757d;">
                &copy; <?php echo date('Y'); ?> Velantisdermatology Pvt. Ltd. All rights reserved.
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function switchTab(type) {
            const slider = document.getElementById('slider');
            const loginForm = document.getElementById('loginForm');
            const signupForm = document.getElementById('signupForm');
            const tabs = document.querySelectorAll('.auth-tab');

            if (type === 'login') {
                slider.style.left = '4px';
                loginForm.style.display = 'block';
                signupForm.style.display = 'none';
                tabs[0].classList.add('active');
                tabs[1].classList.remove('active');
            } else {
                slider.style.left = '50%';
                loginForm.style.display = 'none';
                signupForm.style.display = 'block';
                tabs[1].classList.add('active');
                tabs[0].classList.remove('active');
            }
        }

        // Strict Real-time Validation Logic
        document.addEventListener('input', function (e) {
            // 1. Name Validation (Letters and Spaces only)
            if (e.target.id === 'name') {
                e.target.value = e.target.value.replace(/[^a-zA-Z\s]/g, '');
            }
            
            // 2. Mobile Number Validation (Digits only, max 10)
            if (e.target.id === 'mobile_number' || e.target.id === 'identifier' && /^\d+$/.test(e.target.value)) {
                e.target.value = e.target.value.replace(/[^0-9]/g, '');
                if (e.target.value.length > 10) {
                    e.target.value = e.target.value.slice(0, 10);
                }
            }
            
            // 3. Email & Username Sanitization (Restrict to valid email characters)
            if (e.target.id === 'username' || e.target.id === 'email') {
                e.target.value = e.target.value.replace(/[^a-zA-Z0-9@._%+-]/g, '');
            }
        });

        // OTP Handling
        $(document).ready(function() {
            let timerInterval;

            $('#sendOtpBtn').click(function() {
                const email = $('#signupForm #email').val();
                
                if (!email || !email.includes('@')) {
                    alert('Please enter a valid email address first.');
                    return;
                }

                const btn = $(this);
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

                $.ajax({
                    url: 'ajax-otp',
                    type: 'POST',
                    data: { email: email.trim() },
                    contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#otpGroup').slideDown();
                            startTimer(60);
                            alert('OTP has been sent to ' + email);
                        } else {
                            alert(response.message || 'Failed to send OTP.');
                            btn.prop('disabled', false).text('Send OTP');
                        }
                    },
                    error: function() {
                        alert('Error communicating with server.');
                        btn.prop('disabled', false).text('Send OTP');
                    }
                });
            });

            function startTimer(duration) {
                let timer = duration, minutes, seconds;
                const display = $('#otpTimer');
                const btn = $('#sendOtpBtn');
                
                clearInterval(timerInterval);
                timerInterval = setInterval(function () {
                    minutes = parseInt(timer / 60, 10);
                    seconds = parseInt(timer % 60, 10);

                    seconds = seconds < 10 ? "0" + seconds : seconds;

                    display.text("Resend OTP available in " + minutes + ":" + seconds);

                    if (--timer < 0) {
                        clearInterval(timerInterval);
                        display.text("");
                        btn.prop('disabled', false).text('Resend OTP');
                    }
                }, 1000);
            }
        });

        // Preserve tab state on error/success
        <?php if (isset($_POST['action']) && $_POST['action'] === 'signup'): ?>
            switchTab('signup');
        <?php endif; ?>

        // Signup notification is now handled securely by the backend (PHP)

    </script>
</body>

</html>