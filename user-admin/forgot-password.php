<?php
session_start();
require_once 'secure/db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    
    if (empty($email)) {
        $error = "Please enter your email address.";
    } else {
        // Check if user exists
        $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($user = $result->fetch_assoc()) {
            // Generate token
            $token = bin2hex(random_bytes(32));
            $expiry = date("Y-m-d H:i:s", strtotime("+2 hours"));
            
            // Save token to DB
            $update = $conn->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE id = ?");
            $update->bind_param("ssi", $token, $expiry, $user['id']);
            
            if ($update->execute()) {
                // Determine base URL
                $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
                $host = $_SERVER['HTTP_HOST'];
                $current_dir = dirname($_SERVER['REQUEST_URI']);
                $reset_link = "$protocol://$host$current_dir/reset-password.php?token=$token";
                
                // Send notification
                $notif_data = [
                    'action' => 'reset_password',
                    'name' => $user['name'],
                    'email' => $email,
                    'reset_link' => $reset_link
                ];
                
                if (send_apps_script_notification($notif_data)) {
                    $success = "A password reset link has been sent to your email address.";
                } else {
                    $error = "Failed to send reset email. Please try again later.";
                }
            } else {
                $error = "An error occurred. Please try again.";
            }
            $update->close();
        } else {
            // Don't reveal if email exists for security, but for now we follow user's generic need
            $error = "Email address not found.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Velantisdermatology</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="login-bg">
        <div class="login-card">
            <h4 class="mb-4">
                <i class="fas fa-key me-2 text-gold"></i> Forgot Password?
            </h4>
            <p class="text-muted text-center mb-4 small" style="line-height: 1.6;">
                Enter your registered email address and we'll send you a link to reset your password.
            </p>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-1"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success" style="background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;">
                    <i class="fas fa-check-circle me-1"></i> <?php echo htmlspecialchars($success); ?>
                </div>
                <div class="mt-4">
                    <a href="login.php" class="btn btn-primary">
                        Back to Login
                    </a>
                </div>
            <?php else: ?>
                <form method="POST">
                    <div class="form-group mb-4">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="example@mail.com" 
                            pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                            title="Please enter a valid email address" required>
                    </div>
                    <button type="submit" class="btn btn-primary fw-bold">
                        Send Reset Link
                    </button>
                    <div class="auth-footer-link">
                        Remembered your password? <a href="login.php">Login here</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
