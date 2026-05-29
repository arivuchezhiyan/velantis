<?php 
require_once 'header.php'; 
require_once 'secure/db_connect.php';

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'User';

// Check if partnership record exists
$stmt = $conn->prepare("SELECT status, certificate, aadhar_doc, pan_doc, gst_doc FROM partnership_details WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$partnership = $stmt->get_result()->fetch_assoc();
$stmt->close();

require_once 'side-bar.php'; 
?>

<main class="main-content">
    <div class="container-fluid">
        
        <!-- Welcome Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card p-5 border-0 shadow-lg position-relative overflow-hidden" 
                     style="background: linear-gradient(135deg, #0A192F 0%, #112240 100%); border-radius: 24px;">
                    <!-- Decorative Circle Abstract -->
                    <div style="position: absolute; width: 300px; height: 300px; background: rgba(184, 142, 68, 0.05); border-radius: 50%; top: -100px; right: -50px;"></div>
                    
                    <div class="d-flex justify-content-between align-items-center position-relative">
                        <div>
                            <span class="badge mb-3 px-3 py-2" style="background: rgba(184, 142, 68, 0.2); color: #B88E44;">Logged in as <?php echo htmlspecialchars($role); ?></span>
                            <h1 class="display-5 fw-bold text-white mb-2">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
                            <p class="text-white-50 mb-0 lead">Manage your Monvex services and partnership from your personalized command center.</p>
                        </div>
                        <div class="d-none d-lg-block">
                             <div class="icon-shape rounded-4" style="width: 100px; height: 100px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
                                <i class="fas fa-rocket fa-3x" style="color: var(--primary-color);"></i>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <?php if ($role === 'Admin' || $role === 'Developer' || $role === 'Administrator'): ?>
            <!-- Admin Stats Grid -->
            <div class="row g-4 mb-4">
                <!-- Users -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm hover-up branded-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="icon-shape bg-soft-gold text-gold rounded-3 p-3">
                                    <i class="fas fa-users fa-lg"></i>
                                </div>
                                <span class="badge bg-soft-gold text-gold rounded-pill">Total</span>
                            </div>
                            <h6 class="text-muted text-uppercase small fw-bold mb-1">Total Users</h6>
                            <h2 class="fw-bold mb-0">
                                <?php 
                                $result = $conn->query("SELECT count(*) as count FROM users");
                                echo $result ? $result->fetch_assoc()['count'] : 0;
                                ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <!-- Partnership Requests -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm hover-up branded-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="icon-shape bg-soft-gold text-gold rounded-3 p-3">
                                    <i class="fas fa-handshake fa-lg"></i>
                                </div>
                                <span class="badge bg-soft-gold text-gold rounded-pill">Requests</span>
                            </div>
                            <h6 class="text-muted text-uppercase small fw-bold mb-1">Partnerships</h6>
                            <div class="d-flex align-items-baseline gap-2">
                                <h2 class="fw-bold mb-0">
                                    <?php 
                                    $result = $conn->query("SELECT count(*) as count FROM partnership_details");
                                    echo $result ? $result->fetch_assoc()['count'] : 0;
                                    ?>
                                </h2>
                                <span class="small text-muted">Total</span>
                            </div>
                            <div class="mt-2 small">
                                <span class="text-warning fw-bold">
                                    <?php echo $conn->query("SELECT count(*) FROM partnership_details WHERE status = 'pending'")->fetch_row()[0]; ?> Pending
                                </span>
                                <span class="mx-1">•</span>
                                <span class="text-success fw-bold">
                                    <?php echo $conn->query("SELECT count(*) FROM partnership_details WHERE status = 'approved'")->fetch_row()[0]; ?> Approved
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enquiries -->
                <div class="col-md-6 col-lg-2">
                    <a href="enquiry-leads.php" class="text-decoration-none">
                        <div class="card h-100 border-0 shadow-sm hover-up branded-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="icon-shape bg-soft-gold text-gold rounded-3 p-3">
                                        <i class="fas fa-calendar-check fa-lg"></i>
                                    </div>
                                    <span class="badge bg-soft-gold text-gold rounded-pill">Total</span>
                                </div>
                                <h6 class="text-muted text-uppercase small fw-bold mb-1">Enquiries</h6>
                                <h2 class="fw-bold mb-0 text-dark">
                                    <?php 
                                    $result = $conn->query("SELECT count(*) as count FROM appointments");
                                    echo $result ? $result->fetch_assoc()['count'] : 0;
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Contact Leads -->
                <div class="col-md-6 col-lg-2">
                    <a href="contact-leads.php" class="text-decoration-none">
                        <div class="card h-100 border-0 shadow-sm hover-up branded-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="icon-shape bg-soft-gold text-gold rounded-3 p-3">
                                        <i class="fas fa-envelope-open-text fa-lg"></i>
                                    </div>
                                    <span class="badge bg-soft-gold text-gold rounded-pill">Total</span>
                                </div>
                                <h6 class="text-muted text-uppercase small fw-bold mb-1">Contact Leads</h6>
                                <h2 class="fw-bold mb-0 text-dark">
                                    <?php 
                                    $result = $conn->query("SELECT count(*) as count FROM contact_leads");
                                    echo $result ? $result->fetch_assoc()['count'] : 0;
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Blog Posts -->
                <div class="col-md-6 col-lg-2">
                    <div class="card h-100 border-0 shadow-sm hover-up branded-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="icon-shape bg-soft-gold text-gold rounded-3 p-3">
                                    <i class="fas fa-newspaper fa-lg"></i>
                                </div>
                                <span class="badge bg-soft-gold text-gold rounded-pill">Content</span>
                            </div>
                            <h6 class="text-muted text-uppercase small fw-bold mb-1">Total Blogs</h6>
                            <h2 class="fw-bold mb-0">
                                <?php 
                                $result = $conn->query("SELECT count(*) as count FROM posts");
                                echo $result ? $result->fetch_assoc()['count'] : 0;
                                ?>
                            </h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 16px;">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0">Admin Quick Actions</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-sm-6 col-md-4 col-lg-3">
                                    <a href="create-user.php" class="btn btn-quick-action w-100 py-3 d-flex flex-column align-items-center gap-2 shadow-none">
                                        <i class="fas fa-user-plus fs-4"></i>
                                        <span class="small fw-bold">Create User</span>
                                    </a>
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-3">
                                    <a href="partnership-info.php" class="btn btn-quick-action w-100 py-3 d-flex flex-column align-items-center gap-2 shadow-none">
                                        <i class="fas fa-file-contract fs-4"></i>
                                        <span class="small fw-bold">Partnership Apps</span>
                                    </a>
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-3">
                                    <a href="create-blog.php" class="btn btn-quick-action w-100 py-3 d-flex flex-column align-items-center gap-2 shadow-none">
                                        <i class="fas fa-edit fs-4"></i>
                                        <span class="small fw-bold">Write Blog</span>
                                    </a>
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-3">
                                    <a href="users.php" class="btn btn-quick-action w-100 py-3 d-flex flex-column align-items-center gap-2 shadow-none">
                                        <i class="fas fa-users-cog fs-4"></i>
                                        <span class="small fw-bold">User Management</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- User Specific Dashboard -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm overflow-hidden mb-4">
                        <div class="card-body p-5 text-center">
                            <?php if (!$partnership || empty($partnership['aadhar_doc'])): ?>
                                <div class="mb-4">
                                    <i class="fas fa-handshake fa-5x text-primary opacity-25"></i>
                                </div>
                                <h3 class="fw-bold">Become a Partner</h3>
                                <p class="text-muted mb-4">Unlock professional features and collaborate with us by registering your partnership today.</p>
                                <a href="user-partnership.php" class="btn btn-primary btn-lg px-5">
                                    Apply Now <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            <?php else: ?>
                                <div class="mb-4">
                                    <?php if ($partnership['status'] === 'approved'): ?>
                                        <i class="fas fa-check-circle fa-5x text-success"></i>
                                    <?php elseif ($partnership['status'] === 'rejected'): ?>
                                        <i class="fas fa-times-circle fa-5x text-danger"></i>
                                    <?php else: ?>
                                        <i class="fas fa-spinner fa-spin fa-5x text-warning"></i>
                                    <?php endif; ?>
                                </div>
                                <h3 class="fw-bold">Partnership Status</h3>
                                <p class="text-muted mb-4">
                                    <?php 
                                    if ($partnership['status'] === 'approved') echo "Congratulations! Your partnership is approved.";
                                    elseif ($partnership['status'] === 'rejected') echo "Unfortunately, your partnership request was rejected. Please contact support.";
                                    else echo "Your partnership request is currently being processed. We will notify you soon.";
                                    ?>
                                </p>
                                <div class="d-flex flex-column align-items-center gap-3">
                                    <div class="d-inline-block px-4 py-2 rounded-pill bg-light fw-bold">
                                        Status: 
                                        <span class="text-<?php 
                                            echo $partnership['status'] === 'approved' ? 'success' : ($partnership['status'] === 'rejected' ? 'danger' : 'warning'); 
                                        ?>">
                                            <?php echo ucfirst($partnership['status']); ?>
                                        </span>
                                    </div>
                                    
                                    <?php if ($partnership['status'] === 'approved' && !empty($partnership['certificate'])): ?>
                                        <a href="../<?php echo $partnership['certificate']; ?>" download target="_blank" class="btn btn-success btn-lg px-4 shadow-sm">
                                            <i class="fas fa-file-download me-2"></i> Download My Certificate
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($partnership['aadhar_doc'])): ?>
                                        <div class="mt-4 pt-4 border-top w-100" style="max-width: 500px; margin-left: auto; margin-right: auto;">
                                            <h6 class="fw-bold mb-3 text-muted small text-uppercase">My Submitted Documents</h6>
                                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                                <a href="../<?php echo $partnership['aadhar_doc']; ?>" download class="btn btn-sm btn-outline-gold px-3">
                                                    <i class="fas fa-download me-1"></i> Aadhar Card
                                                </a>
                                                <?php if(!empty($partnership['pan_doc'])): ?>
                                                <a href="../<?php echo $partnership['pan_doc']; ?>" download class="btn btn-sm btn-outline-gold px-3">
                                                    <i class="fas fa-download me-1"></i> PAN Card
                                                </a>
                                                <?php endif; ?>
                                                <?php if(!empty($partnership['gst_doc'])): ?>
                                                <a href="../<?php echo $partnership['gst_doc']; ?>" download class="btn btn-sm btn-outline-gold px-3">
                                                    <i class="fas fa-download me-1"></i> GST Document
                                                </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="mt-4">
                                    <a href="user-partnership.php" class="btn btn-outline-secondary">
                                        View/Update Details
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Quick Links</h5>
                            <div class="list-group list-group-flush">
                                <a href="profile.php" class="list-group-item list-group-item-action border-0 px-0 py-3 d-flex align-items-center">
                                    <i class="fas fa-user-circle me-3 text-primary"></i> Update Profile
                                </a>
                                <a href="user-partnership.php" class="list-group-item list-group-item-action border-0 px-0 py-3 d-flex align-items-center">
                                    <i class="fas fa-file-contract me-3 text-primary"></i> Partnership Docs
                                </a>
                                <a href="logout.php" class="list-group-item list-group-item-action border-0 px-0 py-3 d-flex align-items-center text-danger">
                                    <i class="fas fa-sign-out-alt me-3"></i> Sign Out
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</main>

<style>
/* Dashboard specific styles */
.text-gold { color: #B88E44 !important; }
.bg-soft-gold { background-color: rgba(184, 142, 68, 0.1); }

.hover-up { transition: all 0.3s ease; }
.hover-up:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; }

.branded-card { border-radius: 16px; transition: border-color 0.3s; }
.branded-card:hover { border: 1px solid rgba(184, 142, 68, 0.3); }

.btn-quick-action {
    border: 1px dashed rgba(184, 142, 68, 0.3);
    color: #B88E44;
    transition: all 0.3s ease;
    border-radius: 12px;
}
.btn-quick-action:hover {
    background-color: #0A192F;
    color: #B88E44;
    border-style: solid;
    border-color: #B88E44;
    transform: translateY(-2px);
}

.icon-shape {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.btn-outline-gold {
    color: #B88E44;
    border-color: #B88E44;
    transition: all 0.3s ease;
}
.btn-outline-gold:hover {
    background-color: #B88E44;
    color: #fff;
}
</style>

</body>
</html>
