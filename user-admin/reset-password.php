<?php
session_start();
require_once 'secure/db_connect.php';

$error = '';
$success = '';
$token = $_GET['token'] ?? '';

if (empty($token)) {
    header("Location: login.php");
    exit;
}

// Verify token
$stmt = $conn->prepare("SELECT id, name FROM users WHERE reset_token = ? AND reset_token_expiry > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    $error = "This reset link is invalid or has expired.";
} else {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (strlen($password) < 6) {
            $error = "Password must be at least 6 characters long.";
        } elseif ($password !== $confirm_password) {
            $error = "Passwords do not match.";
        } else {
            // Update password and clear token
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?");
            $update->bind_param("si", $hashed, $user['id']);
            
            if ($update->execute()) {
                $success = "Password reset successful! You can now log in with your new password.";
            } else {
                $error = "Failed to reset password. Please try again.";
            }
            $update->close();
        }
    }
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Velantisdermatology</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="login-bg">
        <div class="login-card">
            <h4>
                <i class="fas fa-lock me-2 text-gold"></i> Reset Password
            </h4>
            
            <?php if ($error && !$success): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-1"></i> <?php echo htmlspecialchars($error); ?>
                </div>
                <div class="mt-4">
                    <a href="forgot-password.php" class="btn btn-primary" style="background: transparent; border: 1px solid var(--primary-color); color: var(--primary-color);">
                        Request New Link
                    </a>
                </div>
            <?php elseif ($success): ?>
                <div class="alert alert-success" style="background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;">
                    <i class="fas fa-check-circle me-1"></i> <?php echo htmlspecialchars($success); ?>
                </div>
                <div class="mt-4">
                    <a href="login.php" class="btn btn-primary fw-bold">
                        Go to Login
                    </a>
                </div>
            <?php else: ?>
                <p class="text-muted text-center mb-4 small">Hello <strong><?php echo htmlspecialchars($user['name']); ?></strong>, please enter and confirm your new password below.</p>
                <form method="POST">
                    <div class="form-group mb-3">
                        <label>New Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Min. 6 characters">
                    </div>
                    <div class="form-group mb-4">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required placeholder="Type again to confirm">
                    </div>
                    <button type="submit" class="btn btn-primary fw-bold">
                        Reset Password <i class="fas fa-check ms-2"></i>
                    </button>
                    <div class="auth-footer-link">
                        <a href="login.php">Back to Login</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
