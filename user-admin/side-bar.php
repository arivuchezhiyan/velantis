<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="dashboard.php" class="sidebar-brand">
            <img src="../velantisdermatology-img/logo.png" alt="Monvex Logo" class="sidebar-logo">
        </a>
    </div>
    
    <div class="sidebar-menu">
        <ul class="nav flex-column">
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
            </li>

            <!-- Content Management Section -->
            <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Developer')): ?>
            <li class="sidebar-section-header">Website</li>
            <li class="nav-item">
                <a href="my-blogs.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'my-blogs.php' ? 'active' : ''; ?>">
                    <i class="fas fa-layer-group"></i> My Blogs
                </a>
                <a href="gallery.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active' : ''; ?>">
                    <i class="fas fa-layer-group"></i> Gallery
                </a>
                <a href="video-blog.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'video-blog.php' ? 'active' : ''; ?>">
                    <i class="fas fa-layer-group"></i> Video Blog
                </a>
                <a href="seo-management.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'seo-management.php' ? 'active' : ''; ?>">
                    <i class="fas fa-search"></i> SEO Manager
                </a>
            </li>
            <?php endif; ?>

            <!-- Leads Management -->
            <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Developer')): ?>
            <li class="sidebar-section-header">Leads</li>
            <li class="nav-item">
                <a href="enquiry-leads.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'enquiry-leads.php' ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-check"></i> Enquiry Leads
                </a>
            </li>
            <li class="nav-item">
                <a href="contact-leads.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact-leads.php' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope-open-text"></i> Contact Leads
                </a>
            </li>
            <?php endif; ?>

            <!-- Account Section -->
            <li class="sidebar-section-header">Account</li>
            <li class="nav-item">
                <a href="profile.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-circle"></i> My Profile
                </a>
            </li>
            <!-- User Dashboard Options -->
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'User'): ?>
            <li class="nav-item">
                <a href="user-partnership.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'user-partnership.php' ? 'active' : ''; ?>">
                    <i class="fas fa-handshake"></i> User Partnership
                </a>
            </li>
            <?php endif; ?>
            
            <!-- Admin/Developer Management -->
            <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Developer')): ?>
            <li class="sidebar-section-header">Management</li>
            <li class="nav-item">
                <a href="partnership-info.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'partnership-info.php' ? 'active' : ''; ?>">
                    <i class="fas fa-briefcase"></i> Partnership Info
                </a>
            </li>
            <li class="nav-item">
                <a href="users.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> All Users
                </a>
            </li>
            <li class="nav-item">
                <a href="create-user.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'create-user.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-plus"></i> Add New User
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </div>
    
    <div class="sidebar-footer">
        <a href="logout.php" class="nav-link text-danger">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</aside>

<!-- Overlay for mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script>
    // Simple toggle script
    document.getElementById('sidebarToggle').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    });

    document.getElementById('sidebarOverlay').addEventListener('click', function() {
        document.getElementById('sidebar').classList.remove('active');
        this.classList.remove('active');
    });
</script>

<style>
/* Overlay styles for mobile */
.sidebar-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 999;
}
.sidebar-overlay.active {
    display: block;
}
/* Ensure logo fits */
.sidebar-brand img {
    max-width: 100%;
}
</style>
