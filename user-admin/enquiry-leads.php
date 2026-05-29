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
    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $lead_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch enquiries
$enquiries = [];
$result = $conn->query("SELECT * FROM appointments ORDER BY created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $enquiries[] = $row;
    }
}
?>

<main class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Enquiry Leads</h3>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Name</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enquiries as $item): ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="small text-muted"><?php echo date('M d, Y H:i', strtotime($item['created_at'])); ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($item['full_name']); ?></div>
                                    <div class="small text-muted"><?php echo htmlspecialchars($item['phone']); ?></div>
                                    <div class="small text-muted"><?php echo htmlspecialchars($item['email']); ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-soft-gold text-gold rounded-pill"><?php echo htmlspecialchars($item['specialty']); ?></span>
                                </td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="lead_id" value="<?php echo $item['id']; ?>">
                                        <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                            <option value="new" <?php echo $item['status'] == 'new' ? 'selected' : ''; ?>>New</option>
                                            <option value="called" <?php echo $item['status'] == 'called' ? 'selected' : ''; ?>>Called</option>
                                            <option value="completed" <?php echo $item['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                            <option value="cancelled" <?php echo $item['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $item['id']; ?>">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>

                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $item['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Enquiry Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <!-- Progress Stepper -->
                                            <div class="status-stepper mb-4">
                                                <?php
                                                $status = $item['status'];
                                                $progress_width = '0%';
                                                $progress_color = '#10b981'; // Green
                                                
                                                if ($status === 'called') {
                                                    $progress_width = '50%';
                                                } elseif ($status === 'completed') {
                                                    $progress_width = '100%';
                                                } elseif ($status === 'cancelled') {
                                                    $progress_width = '100%';
                                                    $progress_color = '#ef4444'; // Red
                                                }
                                                ?>
                                                <div class="stepper-progress-container">
                                                    <div class="stepper-progress" style="width: <?php echo $progress_width; ?>; background-color: <?php echo $progress_color; ?>;"></div>
                                                </div>
                                                
                                                <div class="stepper-step active">
                                                    <div class="stepper-dot"><i class="fas fa-plus"></i></div>
                                                    <div class="stepper-label">New</div>
                                                </div>
                                                
                                                <div class="stepper-step <?php echo ($status === 'called' || $status === 'completed' || $status === 'cancelled') ? 'active' : ''; ?>">
                                                    <div class="stepper-dot"><i class="fas fa-phone"></i></div>
                                                    <div class="stepper-label">Called</div>
                                                </div>
                                                
                                                <?php if ($status === 'cancelled'): ?>
                                                    <div class="stepper-step active cancelled">
                                                        <div class="stepper-dot"><i class="fas fa-times"></i></div>
                                                        <div class="stepper-label">Cancelled</div>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="stepper-step <?php echo ($status === 'completed') ? 'active' : ''; ?>">
                                                        <div class="stepper-dot"><i class="fas fa-check"></i></div>
                                                        <div class="stepper-label">Completed</div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <!-- Appointee Details Card -->
                                            <div class="info-section">
                                                <div class="row g-3">
                                                    <div class="col-12 border-bottom pb-2 mb-1">
                                                        <div class="info-label">Full Name</div>
                                                        <div class="info-val fs-5 text-primary fw-bold">
                                                            <i class="fas fa-user-circle"></i>
                                                            <?php echo htmlspecialchars($item['full_name']); ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="info-label">Phone Number</div>
                                                        <div class="info-val">
                                                            <i class="fas fa-phone-alt"></i>
                                                            <?php echo htmlspecialchars($item['phone']); ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="info-label">Email Address</div>
                                                        <div class="info-val text-break">
                                                            <i class="fas fa-envelope"></i>
                                                            <?php echo htmlspecialchars($item['email'] ?: '—'); ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="info-label">Preferred Date</div>
                                                        <div class="info-val">
                                                            <i class="fas fa-calendar-day"></i>
                                                            <?php echo !empty($item['appointment_date']) ? date('M d, Y', strtotime($item['appointment_date'])) : '—'; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="info-label">Preferred Time</div>
                                                        <div class="info-val">
                                                            <i class="fas fa-clock"></i>
                                                            <?php 
                                                            if (stripos($item['message'], 'Preferred Time:') !== false) {
                                                                echo str_ireplace('Preferred Time: ', '', $item['message']);
                                                            } else {
                                                                echo ucfirst($item['preferred_session'] ?: '—'); 
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 pt-1">
                                                        <div class="info-label">Interested Service</div>
                                                        <div class="mt-1">
                                                            <span class="service-pill"><?php echo htmlspecialchars($item['specialty']); ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <div class="info-label">Message / Details</div>
                                                <div class="detail-box <?php echo htmlspecialchars($status); ?> mt-1">
                                                    <div class="text-dark" style="white-space: pre-line; font-size: 0.9rem; line-height: 1.5;">
                                                        <?php echo htmlspecialchars($item['message']); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="text-muted small text-end pt-2">
                                                <i class="far fa-paper-plane me-1"></i> Submitted on: <?php echo date('M d, Y H:i:s', strtotime($item['created_at'])); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php if (empty($enquiries)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No enquiry leads found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
.bg-soft-gold { background-color: rgba(184, 142, 68, 0.1); color: #B88E44; }
.text-gold { color: #B88E44; }
.table-hover tbody tr:hover { background-color: rgba(184, 142, 68, 0.02); }

/* Premium Modal styling */
.modal-content {
    border-radius: 20px;
    overflow: hidden;
    border: none;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
}
.modal-header {
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
    padding: 20px 24px;
    position: relative;
}
.modal-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #2d4df5, #59b7ff);
}
.modal-title {
    font-weight: 700;
    color: #1d2746 !important;
    font-size: 1.25rem;
    font-family: 'Inter', sans-serif;
}
.btn-close {
    background-color: #f1f5f9;
    padding: 8px;
    border-radius: 50%;
    transition: all 0.2s ease;
    opacity: 0.8;
}
.btn-close:hover {
    background-color: #e2e8f0;
    opacity: 1;
    transform: rotate(90deg);
}

/* Premium Info Section Grid */
.info-section {
    background: #f8fafc;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid #f1f5f9;
}
.info-label {
    font-size: 0.72rem;
    text-transform: uppercase;
    color: #64748b;
    font-weight: 700;
    letter-spacing: 0.05em;
    margin-bottom: 4px;
}
.info-val {
    font-size: 0.95rem;
    font-weight: 600;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 8px;
}
.info-val i {
    color: #2d4df5;
    font-size: 0.95rem;
}

/* Service Badge */
.service-pill {
    display: inline-block;
    padding: 6px 14px;
    font-size: 0.8rem;
    font-weight: 700;
    border-radius: 50px;
    background-color: rgba(45, 77, 245, 0.08);
    color: #2d4df5;
    border: 1px solid rgba(45, 77, 245, 0.15);
}

/* Message / Details Block */
.detail-box {
    background: #ffffff;
    border-radius: 12px;
    padding: 16px;
    border-left: 4px solid #cbd5e1;
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.015);
}
.detail-box.new { border-left-color: #2d4df5; }
.detail-box.called { border-left-color: #b88e44; }
.detail-box.completed { border-left-color: #10b981; }
.detail-box.cancelled { border-left-color: #ef4444; }

/* Progress Stepper Styles */
.status-stepper {
    display: flex;
    justify-content: space-between;
    position: relative;
    margin-bottom: 32px;
    padding: 0 30px;
}
.stepper-progress-container {
    position: absolute;
    top: 18px;
    left: 48px;
    right: 48px;
    height: 4px;
    background: #e2e8f0;
    z-index: 1;
    border-radius: 2px;
}
.stepper-progress {
    height: 100%;
    width: 0;
    z-index: 2;
    transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border-radius: 2px;
}
.stepper-step {
    position: relative;
    z-index: 3;
    text-align: center;
    flex: 1;
}
.stepper-dot {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #ffffff;
    border: 3px solid #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 8px;
    font-size: 13px;
    color: #64748b;
    transition: all 0.3s ease;
}
.stepper-label {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
/* Stepper Active/Completed styling */
.stepper-step.active .stepper-dot {
    border-color: #10b981;
    color: #10b981;
    background: #ecfdf5;
    box-shadow: 0 0 0 5px rgba(16, 185, 129, 0.15);
}
.stepper-step.active .stepper-label {
    color: #047857;
    font-weight: 800;
}
.stepper-step.cancelled.active .stepper-dot {
    border-color: #ef4444;
    color: #ef4444;
    background: #fef2f2;
    box-shadow: 0 0 0 5px rgba(239, 68, 68, 0.15);
}
.stepper-step.cancelled.active .stepper-label {
    color: #b91c1c;
    font-weight: 800;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
