<?php
require_once 'header.php';
require_once 'side-bar.php';
require_once 'secure/db_connect.php';
require_admin(); // Ensure only admin/developer can access

$msg = ''; $msg_type = '';

// Handle Status Updates/Certificate Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'approve' && isset($_POST['application_id'])) {
        $app_id = intval($_POST['application_id']);
        $new_status = 'approved';
        
        $certificate_path = '';
        if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../uploads/certificates/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            
            $ext = pathinfo($_FILES['certificate']['name'], PATHINFO_EXTENSION);
            $filename = 'cert_' . $app_id . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['certificate']['tmp_name'], $upload_dir . $filename)) {
                $certificate_path = 'uploads/certificates/' . $filename;
            }
        }

        if ($certificate_path) {
            $update_stmt = $conn->prepare("UPDATE partnership_details SET status = ?, certificate = ? WHERE id = ?");
            $update_stmt->bind_param("ssi", $new_status, $certificate_path, $app_id);
            if ($update_stmt->execute()) {
                $msg = "Application approved and certificate uploaded."; $msg_type = "success";
            } else {
                $msg = "Error updating application status."; $msg_type = "danger";
            }
            $update_stmt->close();
        } else {
            $msg = "Please upload a valid certificate for approval."; $msg_type = "warning";
        }
    } elseif (isset($_POST['new_status']) && $_POST['new_status'] === 'rejected' && isset($_POST['application_id'])) {
        $app_id = intval($_POST['application_id']);
        $new_status = 'rejected';
        $update_stmt = $conn->prepare("UPDATE partnership_details SET status = ? WHERE id = ?");
        $update_stmt->bind_param("si", $new_status, $app_id);
        if ($update_stmt->execute()) {
            $msg = "Application rejected."; $msg_type = "success";
        } else {
            $msg = "Error updating status."; $msg_type = "danger";
        }
        $update_stmt->close();
    }
}

// Fetch all applications
$applications = [];
$res = $conn->query("SELECT p.*, u.username, u.email as user_email, u.uiq_id FROM partnership_details p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC");
if ($res) {
    while($row = $res->fetch_assoc()){
        $applications[] = $row;
    }
}
?>

<main class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Partnership Applications</h3>
            <span class="badge bg-soft-primary text-primary"><?php echo count($applications); ?> Total Applications</span>
        </div>

        <?php if ($msg): ?>
            <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show">
                <?php echo $msg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>User Information</th>
                                <th>Company Details</th>
                                <th>KYC Documents</th>
                                <th>Submitted On</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($applications)): ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted">No applications found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?php echo htmlspecialchars($app['name']); ?></div>
                                        <div class="small fw-bold text-primary mb-1"><i class="fas fa-id-badge me-1"></i> <?php echo htmlspecialchars($app['uiq_id']); ?></div>
                                        <div class="small text-muted">@<?php echo htmlspecialchars($app['username']); ?></div>
                                        <div class="small text-muted"><?php echo htmlspecialchars($app['user_email']); ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?php echo htmlspecialchars($app['company_name']); ?></div>
                                        <div class="small text-muted"><i class="fas fa-phone me-1"></i> <?php echo htmlspecialchars($app['phone_number']); ?></div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            <?php foreach(['aadhar_doc'=>'Aadhar','pan_doc'=>'PAN','gst_doc'=>'GST'] as $key => $label): ?>
                                                <?php if($app[$key]): ?>
                                                    <a href="../<?php echo $app[$key]; ?>" download target="_blank" class="badge bg-soft-info text-info text-decoration-none">
                                                        <i class="fas fa-download me-1"></i> <?php echo $label; ?>
                                                    </a>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                            <?php if ($app['certificate']): ?>
                                                <a href="../<?php echo $app['certificate']; ?>" target="_blank" class="badge bg-soft-success text-success text-decoration-none">
                                                    <i class="fas fa-certificate me-1"></i> Certificate
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="small text-muted"><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $app['status'] === 'approved' ? 'success' : ($app['status'] === 'rejected' ? 'danger' : 'warning'); 
                                        ?>">
                                            <?php echo ucfirst($app['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <?php if ($app['status'] !== 'approved'): ?>
                                                <button type="button" class="btn btn-sm btn-success" onclick="openApproveModal(<?php echo $app['id']; ?>, '<?php echo addslashes($app['name']); ?>')">
                                                    Approve
                                                </button>
                                            <?php endif; ?>
                                            
                                            <?php if ($app['status'] !== 'rejected'): ?>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Reject this application?');">
                                                    <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                                    <button type="submit" name="new_status" value="rejected" class="btn btn-sm btn-danger">Reject</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Approval Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            <input type="hidden" name="application_id" id="modal_app_id">
            <input type="hidden" name="action" value="approve">
            <div class="modal-header">
                <h5 class="modal-title">Approve Application: <span id="modal_app_name"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Upload Partnership Certificate</label>
                    <input type="file" name="certificate" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                    <div class="form-text">Approval requires a certificate file to be shared with the user.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Confirm Approval & Upload</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openApproveModal(id, name) {
    document.getElementById('modal_app_id').value = id;
    document.getElementById('modal_app_name').textContent = name;
    new bootstrap.Modal(document.getElementById('approveModal')).show();
}
</script>

<style>
.bg-soft-info { background-color: rgba(76, 201, 240, 0.1); }
.bg-soft-primary { background-color: rgba(186, 12, 197, 0.1); }
.bg-soft-success { background-color: rgba(40, 167, 69, 0.1); }
</style>
</body>
</html>
