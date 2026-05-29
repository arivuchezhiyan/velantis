<?php
require_once 'header.php';
require_once 'side-bar.php';
require_once 'secure/db_connect.php';

// Fetch current user details for autofill
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, email, mobile_number, company_name, uiq_id FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Check if partnership record exists
$stmt = $conn->prepare("SELECT * FROM partnership_details WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$partnership = $stmt->get_result()->fetch_assoc() ?: []; // Ensure it's an array if no record
$stmt->close();

$msg = '';
$msg_type = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone_number']);
    $company = trim($_POST['company_name']);

    $upload_dir = __DIR__ . '/../uploads/partnership/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

    $aadhar_doc = $partnership['aadhar_doc'] ?? '';
    $pan_doc = $partnership['pan_doc'] ?? '';
    $gst_doc = $partnership['gst_doc'] ?? '';

    // Function to handle upload
    function handleUpload($file_key, $current_file, $upload_dir) {
        if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES[$file_key]['name'], PATHINFO_EXTENSION);
            $filename = time() . '_' . $file_key . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($_FILES[$file_key]['tmp_name'], $upload_dir . $filename)) {
                return 'uploads/partnership/' . $filename;
            }
        }
        return $current_file;
    }

    $aadhar_doc = handleUpload('aadhar_doc', $aadhar_doc, $upload_dir);
    $pan_doc = handleUpload('pan_doc', $pan_doc, $upload_dir);
    $gst_doc = handleUpload('gst_doc', $gst_doc, $upload_dir);

    $uiq_id = $user_data['uiq_id'] ?? '';

    if ($partnership) {
        // Update
        $stmt = $conn->prepare("UPDATE partnership_details SET name = ?, phone_number = ?, company_name = ?, aadhar_doc = ?, pan_doc = ?, gst_doc = ?, uiq_id = ?, status = 'pending' WHERE user_id = ?");
        $stmt->bind_param("sssssssi", $name, $phone, $company, $aadhar_doc, $pan_doc, $gst_doc, $uiq_id, $user_id);
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO partnership_details (user_id, uiq_id, name, phone_number, company_name, aadhar_doc, pan_doc, gst_doc, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("isssssss", $user_id, $uiq_id, $name, $phone, $company, $aadhar_doc, $pan_doc, $gst_doc);
    }

    if ($stmt->execute()) {
        // --- Send Notification via PHP (With Attachments) ---
        $files_payload = [];
        $docs = [
            'aadhar_doc' => 'Aadhar_Card',
            'pan_doc' => 'PAN_Card',
            'gst_doc' => 'GST_Document'
        ];
        
        foreach ($docs as $var_name => $label) {
            $file_path = $$var_name;
            if (!empty($file_path)) {
                $full_path = __DIR__ . '/../' . $file_path;
                if (file_exists($full_path)) {
                    $files_payload[] = [
                        'filename' => $label . '_' . basename($file_path),
                        'mimeType' => mime_content_type($full_path),
                        'base64' => base64_encode(file_get_contents($full_path))
                    ];
                }
            }
        }

        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
        $baseUrl = $protocol . "://" . $_SERVER['HTTP_HOST'] . str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);
        // Adjust baseUrl to point to the root instead of user-admin
        $baseUrl = str_replace('/user-admin/', '/', $baseUrl);
        $baseUrl = rtrim($baseUrl, '/');

        $notif_data = [
            'action' => 'partnership',
            'name' => $name,
            'phone' => $phone,
            'email' => $user_data['email'] ?? '',
            'username' => $_SESSION['username'] ?? 'User',
            'company' => $company,
            'uiq_id' => $uiq_id,
            'files' => $files_payload,
            'aadhar_url' => !empty($aadhar_doc) ? $baseUrl . '/' . $aadhar_doc : '',
            'pan_url' => !empty($pan_doc) ? $baseUrl . '/' . $pan_doc : '',
            'gst_url' => !empty($gst_doc) ? $baseUrl . '/' . $gst_doc : ''
        ];
        send_apps_script_notification($notif_data);

        $_SESSION['partnership_msg'] = "Partnership information submitted successfully and is under review.";
        $_SESSION['partnership_msg_type'] = "success";
        header("Location: user-partnership.php?status=success");
        exit;
    } else {
        $msg = "Error submitting information: " . $conn->error;
        $msg_type = "danger";
    }
    $stmt->close();
}

// Check session messages
if (isset($_SESSION['partnership_msg'])) {
    $msg = $_SESSION['partnership_msg'];
    $msg_type = $_SESSION['partnership_msg_type'] ?? 'info';
    unset($_SESSION['partnership_msg'], $_SESSION['partnership_msg_type']);
}
?>

<style>
    .upload-box {
        border: 2px dashed #e2e8f0;
        border-radius: 24px;
        padding: 30px 20px;
        text-align: center;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        background: #ffffff;
        cursor: pointer;
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
    .upload-box:hover {
        border-color: var(--primary-color);
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    }
    .upload-box i.main-icon {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 15px;
        opacity: 0.9;
        transition: var(--transition);
    }
    .upload-box:hover i.main-icon {
        transform: scale(1.1);
        opacity: 1;
    }
    .upload-box .upload-label {
        display: block;
        font-weight: 700;
        color: var(--secondary-color);
        margin-bottom: 6px;
        font-size: 1.1rem;
        letter-spacing: -0.3px;
    }
    .upload-box .upload-hint {
        font-size: 0.8rem;
        color: var(--text-light);
        margin-bottom: 15px;
    }
    .upload-box input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 1;
    }
    
    /* Premium Status Badges */
    .status-badge {
        position: relative;
        z-index: 5;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 10px;
        transition: var(--transition);
    }
    .status-badge.uploaded {
        background: rgba(27, 77, 62, 0.1);
        color: #1B4D3E;
        border: 1px solid rgba(27, 77, 62, 0.2);
    }
    .status-badge.selected {
        background: rgba(184, 142, 68, 0.1);
        color: #B88E44;
        border: 1px solid rgba(184, 142, 68, 0.2);
        animation: pulseFade 2s infinite;
    }
    @keyframes pulseFade {
        0% { opacity: 1; }
        50% { opacity: 0.7; }
        100% { opacity: 1; }
    }

    /* Premium View Action */
    .view-action {
        position: relative;
        z-index: 10;
        display: inline-flex;
        align-items: center;
        margin-top: 15px;
        padding: 8px 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        color: var(--primary-color);
        font-weight: 600;
        font-size: 0.85rem;
        transition: var(--transition);
    }
    .view-action:hover {
        background: var(--primary-color);
        color: #fff;
        transform: scale(1.05);
        border-color: var(--primary-color);
        box-shadow: 0 4px 12px rgba(184, 142, 68, 0.25);
    }

    .has-file {
        border-style: solid;
        border-color: rgba(184, 142, 68, 0.3);
        background: #fffcf8;
    }
    .btn-apply {
        background: linear-gradient(135deg, #B88E44 0%, #8A6D3B 100%);
        border: none;
        box-shadow: 0 4px 15px rgba(184, 142, 68, 0.3);
        transition: all 0.3s ease;
    }
    .btn-apply:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(184, 142, 68, 0.4);
        background: linear-gradient(135deg, #8A6D3B 0%, #B88E44 100%);
    }
</style>
<main class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold"><i class="fas fa-handshake me-2"></i> User Partnership</h3>
                    <?php if (!empty($partnership)): ?>
                        <span class="badge bg-<?php 
                            $status = $partnership['status'] ?? 'pending';
                            echo $status === 'approved' ? 'success' : ($status === 'rejected' ? 'danger' : 'warning'); 
                        ?> py-2 px-3 fs-6">
                            Status: <?php echo ucfirst($status); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <?php if ($msg): ?>
                    <div class="alert alert-<?php echo $msg_type; ?> shadow-sm">
                        <i class="fas <?php echo $msg_type === 'success' ? 'fa-check-circle' : 'fa-info-circle'; ?> me-2"></i>
                        <?php echo $msg; ?>
                    </div>
                <?php endif; ?>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form method="POST" enctype="multipart/form-data" id="partnershipForm" onsubmit="let btn = document.getElementById('submitBtn'); btn.disabled = true; btn.innerHTML = '<i class=\'fas fa-spinner fa-spin me-2\'></i> Setting up...'; return true;">

                            <div class="row g-4">
                                <!-- Pre-filled & Locked Fields -->
                                <div class="col-md-4">
                                    <label class="form-label text-muted small fw-bold">Unique ID (Read Only)</label>
                                    <input type="text" class="form-control bg-light fw-bold text-primary" value="<?php echo htmlspecialchars($user_data['uiq_id'] ?? ''); ?>" disabled>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted small fw-bold">Username (Read Only)</label>
                                    <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" disabled>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted small fw-bold">Email (Read Only)</label>
                                    <input type="email" class="form-control bg-light" value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>" disabled>
                                </div>

                                <!-- Editable Fields -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold" for="name">Full Name</label>
                                    <input type="text" name="name" id="name" class="form-control" 
                                           value="<?php echo htmlspecialchars($partnership['name'] ?? $user_data['name'] ?? ''); ?>" 
                                           pattern="[a-zA-Z\s]+" title="Name should only contain letters and spaces" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold" for="phone_number">Phone Number</label>
                                    <input type="text" name="phone_number" id="phone_number" class="form-control" 
                                           value="<?php echo htmlspecialchars($partnership['phone_number'] ?? $user_data['mobile_number'] ?? ''); ?>" 
                                           pattern="[0-9]{10}" maxlength="10" 
                                           title="Phone number should contain exactly 10 digits" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold" for="email">Email Address</label>
                                    <input type="email" name="email" id="email" class="form-control" 
                                           value="<?php echo htmlspecialchars($partnership['email'] ?? $user_data['email'] ?? ''); ?>" 
                                           pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                                           title="Please enter a valid email address" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold" for="company_name">Company Name</label>
                                    <input type="text" name="company_name" id="company_name" class="form-control" 
                                           value="<?php echo htmlspecialchars($partnership['company_name'] ?? $user_data['company_name'] ?? ''); ?>" required>
                                </div>

                                <hr class="my-4 text-muted">
                                <h5 class="fw-bold mb-3">Documents Upload</h5>
                                <p class="text-muted small mb-4">Please upload the required documents for verification. PDF, JPG, PNG accepted.</p>

                                <!-- Documents Section -->
                                <div class="col-md-4">
                                    <div class="upload-box <?php echo !empty($partnership['aadhar_doc']) ? 'has-file' : ''; ?>">
                                        <i class="fas fa-id-card main-icon"></i>
                                        <span class="upload-label">Aadhar Card</span>
                                        <span class="upload-hint">Upload Front & Back</span>
                                        <input type="file" name="aadhar_doc" accept=".pdf,.jpg,.jpeg,.png" onchange="updateFileStatus(this)">
                                        <?php if (!empty($partnership['aadhar_doc'])): ?>
                                            <div class="status-badge uploaded">
                                                <i class="fas fa-check-circle"></i> Already Uploaded
                                            </div>
                                            <a href="../<?php echo $partnership['aadhar_doc']; ?>" target="_blank" class="view-action">
                                                <i class="fas fa-eye me-2"></i> View Current
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="upload-box <?php echo !empty($partnership['pan_doc']) ? 'has-file' : ''; ?>">
                                        <i class="fas fa-address-card main-icon"></i>
                                        <span class="upload-label">PAN Card</span>
                                        <span class="upload-hint">Standard PAN Copy</span>
                                        <input type="file" name="pan_doc" accept=".pdf,.jpg,.jpeg,.png" onchange="updateFileStatus(this)">
                                        <?php if (!empty($partnership['pan_doc'])): ?>
                                            <div class="status-badge uploaded">
                                                <i class="fas fa-check-circle"></i> Already Uploaded
                                            </div>
                                            <a href="../<?php echo $partnership['pan_doc']; ?>" target="_blank" class="view-action">
                                                <i class="fas fa-eye me-2"></i> View Current
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="upload-box <?php echo !empty($partnership['gst_doc']) ? 'has-file' : ''; ?>">
                                        <i class="fas fa-file-invoice-dollar main-icon"></i>
                                        <span class="upload-label">GST Document</span>
                                        <span class="upload-hint">Certificate or Latest Return</span>
                                        <input type="file" name="gst_doc" accept=".pdf,.jpg,.jpeg,.png" onchange="updateFileStatus(this)">
                                        <?php if (!empty($partnership['gst_doc'])): ?>
                                            <div class="status-badge uploaded">
                                                <i class="fas fa-check-circle"></i> Already Uploaded
                                            </div>
                                            <a href="../<?php echo $partnership['gst_doc']; ?>" target="_blank" class="view-action">
                                                <i class="fas fa-eye me-2"></i> View Current
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="col-12 mt-5">
                                    <button type="submit" id="submitBtn" class="btn btn-primary btn-apply px-5 py-3 fw-bold w-100" 
                                            <?php echo (!empty($partnership) && ($partnership['status'] ?? '') === 'approved') ? 'disabled' : ''; ?>>
                                        Apply Now
                                    </button>
                                    <?php if (!empty($partnership) && ($partnership['status'] ?? '') === 'approved'): ?>
                                        <p class="text-success text-center mt-3 small"><i class="fas fa-lock me-1"></i> Information is locked as it is already approved.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    function updateFileStatus(input) {
        const box = input.closest('.upload-box');
        if (input.files && input.files[0]) {
            box.classList.add('has-file');
            let statusDiv = box.querySelector('.status-badge.selected');
            if (!statusDiv) {
                statusDiv = document.createElement('div');
                statusDiv.className = 'status-badge selected';
                box.appendChild(statusDiv);
            }
            statusDiv.innerHTML = '<i class="fas fa-file-alt"></i> Ready: ' + input.files[0].name;
            
            // Hide "Already Uploaded" badge if it exists to avoid clutter
            const oldBadge = box.querySelector('.status-badge.uploaded');
            if (oldBadge) oldBadge.style.display = 'none';
        }
    }
    // Partnership notification is now handled securely by the backend (PHP)
</script>
</body>
</html>


