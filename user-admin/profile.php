<?php
require_once 'header.php';
require_once 'side-bar.php';
require_once 'secure/db_connect.php';

$id = $_SESSION['user_id'];

// Fetch current user details
$stmt = $conn->prepare("SELECT username, email, role, uiq_id, password FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $old_password = $_POST['old_password'] ?? '';
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $valid = true;

    if (!empty($password)) {
        // 1. Verify old password
        if (empty($old_password) || !password_verify($old_password, $user['password'])) {
            $error = "Current password verification failed.";
            $valid = false;
        }
        // 2. Check if new passwords match
        elseif ($password !== $confirm_password) {
            $error = "New passwords do not match.";
            $valid = false;
        }
    }

    if ($valid) {
        $sql = "UPDATE users SET email = ?";
        $types = "s";
        $params = [$email];

        if (!empty($password)) {
            $sql .= ", password = ?";
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $types .= "s";
            $params[] = $hash;
        }

        $sql .= " WHERE id = ?";
        $types .= "i";
        $params[] = $id;

        $update = $conn->prepare($sql);
        $update->bind_param($types, ...$params);

        if ($update->execute()) {
            $success = "Profile updated successfully.";
            $_SESSION['email'] = $email; // Update session
            $user['email'] = $email;

            // Re-fetch user to get the new password hash for future edits in same session
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                $user['password'] = $row['password'];
            }
            $stmt->close();
        } else {
            $error = "Failed to update profile.";
        }
        $update->close();
    }
}
?>

<main class="main-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <h3 class="fw-bold mb-4">My Profile</h3>

                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
                    <div class="card-body p-0">
                        <!-- Profile Header Banner-like Section -->
                        <div class="p-4"
                            style="background: linear-gradient(135deg, var(--secondary-color), var(--secondary-dark)); color: white;">
                            <div class="d-flex align-items-center gap-4">
                                <div class="user-avatar"
                                    style="width: 80px; height: 80px; font-size: 2rem; border: 3px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1);">
                                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                </div>
                                <div>
                                    <h4 class="mb-1 text-white fw-bold">
                                        <?php echo htmlspecialchars($user['username']); ?></h4>
                                    <div class="d-flex gap-2">
                                        <span
                                            class="badge bg-white bg-opacity-10 text-white-50 border border-white border-opacity-25">ID:
                                            <?php echo htmlspecialchars($user['uiq_id']); ?></span>
                                        <span class="badge"
                                            style="background: var(--primary-color); color: var(--secondary-color);"><?php echo htmlspecialchars($user['role']); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-4">
                            <!-- View Mode -->
                            <div id="view-profile" style="<?php echo isset($error) ? 'display:none;' : ''; ?>">
                                <div class="row g-4">
                                    <div class="col-12">
                                        <div class="p-3 bg-light rounded-3">
                                            <label
                                                class="form-label text-muted small text-uppercase fw-bold mb-1 d-block">Unique
                                                ID (UIQ)</label>
                                            <p class="h5 fw-bold text-primary mb-0">
                                                <?php echo htmlspecialchars($user['uiq_id']); ?></p>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="p-3 bg-light rounded-3">
                                            <label
                                                class="form-label text-muted small text-uppercase fw-bold mb-1 d-block">Email
                                                Address</label>
                                            <p class="h5 mb-0"><?php echo htmlspecialchars($user['email']); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-top">
                                    <div class="d-grid">
                                        <button type="button" class="btn btn-outline-primary py-2 fw-bold"
                                            id="btn-edit-profile">
                                            <i class="fas fa-edit me-2"></i> Edit My Profile
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit Mode -->
                            <div id="edit-profile" style="<?php echo isset($error) ? '' : 'display:none;'; ?>">
                                <form method="POST">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold small text-uppercase text-muted">Unique ID
                                            (UIQ)</label>
                                        <input type="text" class="form-control bg-light border-0 py-2"
                                            value="<?php echo htmlspecialchars($user['uiq_id']); ?>" readonly disabled>
                                        <div class="form-text small opacity-75">Your unique identifier is permanent.
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold small text-uppercase text-muted">Email
                                            Address</label>
                                        <input type="email" name="email" class="form-control py-2 shadow-sm"
                                            value="<?php echo htmlspecialchars($user['email']); ?>"
                                            pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                                            title="Please enter a valid email address" required>
                                    </div>

                                    <!-- Update Password Section -->
                                    <div class="p-4 rounded-4 mb-4"
                                        style="background: rgba(184, 142, 68, 0.02); border: 1px solid rgba(184, 142, 68, 0.1); border-radius: 20px !important;">
                                        <h6 class="fw-bold mb-4 text-secondary d-flex align-items-center"
                                            style="letter-spacing: 0.5px;">
                                            <i class="fas fa-shield-alt me-2" style="color: #B88E44;"></i> Update
                                            Password
                                        </h6>

                                        <div class="mb-4">
                                            <label class="form-label small fw-bold text-muted mb-2">Current
                                                Password</label>
                                            <input type="password" name="old_password"
                                                class="form-control border-0 shadow-sm py-2 px-3"
                                                placeholder="Enter current password to make changes"
                                                style="background: #fff; border-radius: 12px; height: 48px;" required>
                                        </div>

                                        <div style="height: 1px; background: rgba(0,0,0,0.05); margin: 25px 0;"></div>

                                        <div class="row g-3">
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label small fw-bold text-muted mb-2">New
                                                    Password</label>
                                                <input type="password" name="password"
                                                    class="form-control border-0 shadow-sm py-2 px-3"
                                                    placeholder="Leave blank to keep current"
                                                    style="background: #fff; border-radius: 12px; height: 48px;">
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label small fw-bold text-muted mb-2">Confirm New
                                                    Password</label>
                                                <input type="password" name="confirm_password"
                                                    class="form-control border-0 shadow-sm py-2 px-3"
                                                    placeholder="Confirm your new password"
                                                    style="background: #fff; border-radius: 12px; height: 48px;">
                                            </div>
                                        </div>
                                    </div>

                                    <style>
                                        .btn-update-account {
                                            background: #B88E44;
                                            border: none;
                                            color: #fff;
                                            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                                            border-radius: 14px;
                                            height: 52px;
                                            box-shadow: 0 4px 12px rgba(184, 142, 68, 0.2);
                                        }

                                        .btn-update-account:hover {
                                            background: #8A6D3B;
                                            transform: translateY(-2px);
                                            box-shadow: 0 8px 20px rgba(184, 142, 68, 0.4);
                                            color: #fff;
                                        }

                                        .btn-cancel-profile {
                                            background: transparent;
                                            border: 1px solid #eee;
                                            color: #888;
                                            transition: all 0.3s ease;
                                            border-radius: 14px;
                                            height: 48px;
                                        }

                                        .btn-cancel-profile:hover {
                                            background: #f8f9fa;
                                            color: #666;
                                            border-color: #ddd;
                                        }
                                    </style>

                                    <div class="mt-4">
                                        <button type="submit" class="btn btn-update-account w-100 fw-bold mb-3">
                                            Update Account <i class="fas fa-check-circle ms-2"></i>
                                        </button>
                                        <button type="button" class="btn btn-cancel-profile w-100"
                                            id="btn-cancel-edit">Cancel Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <script>
                        document.getElementById('btn-edit-profile').addEventListener('click', function () {
                            document.getElementById('view-profile').style.display = 'none';
                            document.getElementById('edit-profile').style.display = 'block';
                        });

                        document.getElementById('btn-cancel-edit').addEventListener('click', function () {
                            document.getElementById('edit-profile').style.display = 'none';
                            document.getElementById('view-profile').style.display = 'block';
                        });
                    </script>
                </div>
            </div>

            <div class="col-md-6">
                <!-- Additional profile info or stats could go here -->
                <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0">Account Security</h5>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-shape bg-soft-info text-info rounded-3 me-3"
                                style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Last login</div>
                                <div class="fw-bold">
                                    <?php echo isset($_SESSION['login_time']) ? $_SESSION['login_time'] : 'Just now'; ?>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="icon-shape bg-soft-warning text-warning rounded-3 me-3"
                                style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-key"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Password last changed</div>
                                <div class="fw-bold text-muted opacity-75">Never</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
</body>

</html>