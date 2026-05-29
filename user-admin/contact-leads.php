<?php
require_once 'header.php';
require_once 'side-bar.php';
require_once 'secure/db_connect.php';

// Check if user is Admin or Developer
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'Developer' && $_SESSION['role'] !== 'Administrator')) {
    header("Location: dashboard.php");
    exit();
}

// Handle Status Update
if (isset($_POST['update_status']) && isset($_POST['lead_id'])) {
    $lead_id = intval($_POST['lead_id']);
    $new_status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE contact_leads SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $lead_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch contact leads
$leads = [];
$result = $conn->query("SELECT * FROM contact_leads ORDER BY created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $leads[] = $row;
    }
}
?>

<main class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Contact Form Leads</h3>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($leads as $item): ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="small text-muted"><?php echo date('M d, Y H:i', strtotime($item['created_at'])); ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($item['name']); ?></div>
                                    <div class="small text-muted"><?php echo htmlspecialchars($item['email']); ?></div>
                                </td>
                                <td><?php echo htmlspecialchars($item['phone']); ?></td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="lead_id" value="<?php echo $item['id']; ?>">
                                        <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                            <option value="new" <?php echo $item['status'] == 'new' ? 'selected' : ''; ?>>New</option>
                                            <option value="read" <?php echo $item['status'] == 'read' ? 'selected' : ''; ?>>Read</option>
                                            <option value="responded" <?php echo $item['status'] == 'responded' ? 'selected' : ''; ?>>Responded</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $item['id']; ?>">
                                        <i class="fas fa-comment-alt"></i> View Message
                                    </button>
                                </td>
                            </tr>

                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $item['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header bg-dark text-white">
                                            <h5 class="modal-title">Contact Message</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="mb-3">
                                                <label class="small text-uppercase text-muted fw-bold">From</label>
                                                <p class="h6 mb-1"><?php echo htmlspecialchars($item['name']); ?></p>
                                                <p class="small text-muted"><?php echo htmlspecialchars($item['email']); ?> | <?php echo htmlspecialchars($item['phone']); ?></p>
                                            </div>
                                            <div class="mb-3">
                                                <label class="small text-uppercase text-muted fw-bold">Message</label>
                                                <div class="p-3 bg-light rounded shadow-sm" style="white-space: pre-line;">
                                                    <?php echo htmlspecialchars($item['message']); ?>
                                                </div>
                                            </div>
                                            <div class="text-muted small">
                                                Received on: <?php echo date('M d, Y H:i:s', strtotime($item['created_at'])); ?>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <a href="mailto:<?php echo $item['email']; ?>" class="btn btn-primary w-100">
                                                <i class="fas fa-reply me-2"></i> Reply via Email
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php if (empty($leads)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No contact form leads found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
.table-hover tbody tr:hover { background-color: rgba(184, 142, 68, 0.02); }
</style>

</body>
</html>
