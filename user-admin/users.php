<?php
require_once 'header.php';
require_once 'side-bar.php';
require_once 'secure/db_connect.php';
require_admin();

// Handle Delete Action
if (isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    
    // Check permission
    $can_delete = true;
    $target_res = $conn->query("SELECT role FROM users WHERE id = $delete_id");
    if ($target_res && $target_row = $target_res->fetch_assoc()) {
        if ($target_row['role'] === 'Developer' && $_SESSION['role'] !== 'Developer') {
            $can_delete = false;
            $error_msg = "Access Denied: You cannot delete a Developer account.";
        }
    }

    // Prevent self-delete
    if ($delete_id == $_SESSION['user_id']) {
        $can_delete = false;
        $error_msg = "You cannot delete yourself.";
    }

    if ($can_delete) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            $success_msg = "User deleted successfully.";
        } else {
            $error_msg = "Failed to delete user.";
        }
        $stmt->close();
    }
}

// Fetch users
$users = [];
$result = $conn->query("SELECT id, uiq_id, username, email, role, last_login, created_at FROM users ORDER BY created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
?>

<style>
    /* Table Optimization for "Straight Line" Mobile View */
    .table-responsive {
        border-radius: 12px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .table {
        min-width: 800px; /* Force minimum width to keep it in a straight line */
        margin-bottom: 0;
    }

    .table th, .table td {
        vertical-align: middle;
        white-space: nowrap;
        padding: 1rem 1.25rem;
    }

    /* Fixed width for certain columns */
    .col-id { width: 150px; }
    .col-user { min-width: 250px; white-space: normal; }
    .col-role { width: 120px; }
    .col-status { width: 180px; }
    .col-action { width: 150px; }

    @media (max-width: 768px) {
        .main-content {
            padding: 15px;
        }
        .table th, .table td {
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
        }
        .user-avatar {
            width: 30px !important;
            height: 30px !important;
            font-size: 0.8rem !important;
        }
    }
</style>

<main class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">User Management</h3>
            <a href="create-user.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Add New User
            </a>
        </div>

        <?php if (isset($success_msg)): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>
        <?php if (isset($error_msg)): ?>
            <div class="alert alert-danger"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="bg-light">
                            <tr>
                                <th class="col-id">Unique ID</th>
                                <th class="col-user">User</th>
                                <th class="col-role">Role</th>
                                <th class="col-status">Status/Last Login</th>
                                <th class="">Joined</th>
                                <th class="col-action text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <code class="fw-bold text-primary"><?php echo htmlspecialchars($user['uiq_id']); ?></code>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-3">
                                            <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?php echo htmlspecialchars($user['username']); ?></div>
                                            <div class="small text-muted"><?php echo htmlspecialchars($user['email']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge <?php echo $user['role'] === 'Administrator' ? 'badge-warning' : 'badge-success'; ?>">
                                        <?php echo htmlspecialchars($user['role']); ?>
                                    </span>
                                </td>
                                <td data-label="Status">
                                    <?php if ($user['last_login']): ?>
                                        <span class="text-muted small"><i class="far fa-clock me-1"></i> <?php echo date('M d, Y H:i', strtotime($user['last_login'])); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">Never</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Joined">
                                    <span class="text-muted small"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></span>
                                </td>
                                <td data-label="Actions" class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <?php 
                                        $is_target_dev = ($user['role'] === 'Developer');
                                        $i_am_dev = ($_SESSION['role'] === 'Developer');
                                        
                                        if (!$is_target_dev || $i_am_dev): 
                                        ?>
                                        <a href="edit-user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            <input type="hidden" name="delete_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted small"><i class="fas fa-lock"></i> Protected</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>