<?php
require_once 'header.php';
require_once 'side-bar.php';
require_once 'secure/db_connect.php';
require_admin();

$msg = '';
$msg_type = '';

// Handle Delete Request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM seo_metadata WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $msg = "SEO configurations deleted successfully!";
        $msg_type = "success";
    } else {
        $msg = "Failed to delete SEO configurations.";
        $msg_type = "danger";
    }
    $stmt->close();
}

// Handle Form Submission (Add / Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $page_uri = trim($_POST['page_uri']);
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $keywords = trim($_POST['keywords']);
    $robots = trim($_POST['robots']);
    $canonical_url = trim($_POST['canonical_url']);
    $og_title = trim($_POST['og_title']);
    $og_description = trim($_POST['og_description']);
    $og_image = trim($_POST['og_image']);
    $twitter_title = trim($_POST['twitter_title']);
    $twitter_description = trim($_POST['twitter_description']);
    $twitter_image = trim($_POST['twitter_image']);

    if (empty($page_uri)) {
        $msg = "Page URI is required.";
        $msg_type = "danger";
    } else {
        if ($_POST['action'] === 'add') {
            $stmt = $conn->prepare("INSERT INTO seo_metadata (page_uri, title, description, keywords, robots, canonical_url, og_title, og_description, og_image, twitter_title, twitter_description, twitter_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssssss", $page_uri, $title, $description, $keywords, $robots, $canonical_url, $og_title, $og_description, $og_image, $twitter_title, $twitter_description, $twitter_image);
            if ($stmt->execute()) {
                $msg = "SEO configurations added successfully!";
                $msg_type = "success";
            } else {
                if ($conn->errno == 1062) {
                    $msg = "SEO configurations already exist for this page URI.";
                } else {
                    $msg = "Error adding record: " . $conn->error;
                }
                $msg_type = "danger";
            }
            $stmt->close();
        } elseif ($_POST['action'] === 'edit') {
            $id = intval($_POST['id']);
            $stmt = $conn->prepare("UPDATE seo_metadata SET page_uri = ?, title = ?, description = ?, keywords = ?, robots = ?, canonical_url = ?, og_title = ?, og_description = ?, og_image = ?, twitter_title = ?, twitter_description = ?, twitter_image = ? WHERE id = ?");
            $stmt->bind_param("ssssssssssssi", $page_uri, $title, $description, $keywords, $robots, $canonical_url, $og_title, $og_description, $og_image, $twitter_title, $twitter_description, $twitter_image, $id);
            if ($stmt->execute()) {
                $msg = "SEO configurations updated successfully!";
                $msg_type = "success";
            } else {
                $msg = "Error updating record: " . $conn->error;
                $msg_type = "danger";
            }
            $stmt->close();
        }
    }
}

// Fetch all SEO configurations
$seo_records = [];
$res = $conn->query("SELECT * FROM seo_metadata ORDER BY page_uri ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $seo_records[] = $row;
    }
}
?>

<main class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">SEO Management System</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#seoModal" onclick="openAddModal()">
                <i class="fas fa-plus me-2"></i> Add Page SEO Config
            </button>
        </div>

        <?php if (!empty($msg)): ?>
            <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $msg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Page URI</th>
                                <th>Page Title</th>
                                <th>Meta Description</th>
                                <th>Robots</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($seo_records)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No SEO configurations found. Click "Add Page SEO Config" to create one.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($seo_records as $record): ?>
                                    <tr>
                                        <td class="ps-4 fw-medium text-primary"><?php echo htmlspecialchars($record['page_uri']); ?></td>
                                        <td class="text-truncate" style="max-width: 200px;" title="<?php echo htmlspecialchars($record['title']); ?>">
                                            <?php echo htmlspecialchars($record['title'] ?? '-'); ?>
                                        </td>
                                        <td class="text-truncate" style="max-width: 250px;" title="<?php echo htmlspecialchars($record['description']); ?>">
                                            <?php echo htmlspecialchars($record['description'] ?? '-'); ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars($record['robots'] ?? 'index, follow'); ?></span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-outline-primary me-2" onclick='openEditModal(<?php echo json_encode($record, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <a href="seo-management.php?delete=<?php echo $record['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this config?');">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </a>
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

<!-- Add / Edit Modal -->
<div class="modal fade" id="seoModal" tabindex="-1" aria-labelledby="seoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="seo-management.php">
            <input type="hidden" name="action" id="modalAction" value="add">
            <input type="hidden" name="id" id="recordId" value="">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="seoModalLabel">Add Page SEO Configuration</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Primary Metadata -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Page URI / Filename <span class="text-danger">*</span></label>
                            <input type="text" name="page_uri" id="inputPageUri" class="form-control" placeholder="e.g. index.php or acne-treatment" required>
                            <small class="text-muted">Must match file basename or rewriting rules.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Robots Tag</label>
                            <select name="robots" id="inputRobots" class="form-select">
                                <option value="index, follow">index, follow</option>
                                <option value="noindex, nofollow">noindex, nofollow</option>
                                <option value="index, nofollow">index, nofollow</option>
                                <option value="noindex, follow">noindex, follow</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Page Title</label>
                            <input type="text" name="title" id="inputTitle" class="form-control" placeholder="Page Title tag">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Meta Description</label>
                            <textarea name="description" id="inputDescription" class="form-control" rows="3" placeholder="Page description (recommended under 160 characters)"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Meta Keywords</label>
                            <input type="text" name="keywords" id="inputKeywords" class="form-control" placeholder="Comma-separated keywords">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Canonical URL</label>
                            <input type="url" name="canonical_url" id="inputCanonicalUrl" class="form-control" placeholder="https://www.velantisdermatology.com/page">
                        </div>

                        <!-- Open Graph Segment -->
                        <div class="col-12 border-top pt-3 mt-4">
                            <h6 class="fw-bold text-success mb-3"><i class="fab fa-facebook me-2"></i>Open Graph (OG) Tags</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">OG Title</label>
                            <input type="text" name="og_title" id="inputOgTitle" class="form-control" placeholder="Defaults to Page Title if empty">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">OG Image URL</label>
                            <input type="text" name="og_image" id="inputOgImage" class="form-control" placeholder="https://www.velantisdermatology.com/images/og.jpg">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">OG Description</label>
                            <textarea name="og_description" id="inputOgDescription" class="form-control" rows="2" placeholder="Defaults to Meta Description if empty"></textarea>
                        </div>

                        <!-- Twitter Segment -->
                        <div class="col-12 border-top pt-3 mt-4">
                            <h6 class="fw-bold text-info mb-3"><i class="fab fa-twitter me-2"></i>Twitter Card Tags</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Twitter Title</label>
                            <input type="text" name="twitter_title" id="inputTwitterTitle" class="form-control" placeholder="Defaults to Page Title if empty">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Twitter Image URL</label>
                            <input type="text" name="twitter_image" id="inputTwitterImage" class="form-control" placeholder="Defaults to OG Image URL if empty">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Twitter Description</label>
                            <textarea name="twitter_description" id="inputTwitterDescription" class="form-control" rows="2" placeholder="Defaults to Meta Description if empty"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openAddModal() {
    document.getElementById('seoModalLabel').innerText = 'Add Page SEO Configuration';
    document.getElementById('modalAction').value = 'add';
    document.getElementById('recordId').value = '';
    
    // Clear all inputs
    document.getElementById('inputPageUri').value = '';
    document.getElementById('inputPageUri').readOnly = false;
    document.getElementById('inputTitle').value = '';
    document.getElementById('inputDescription').value = '';
    document.getElementById('inputKeywords').value = '';
    document.getElementById('inputRobots').value = 'index, follow';
    document.getElementById('inputCanonicalUrl').value = '';
    document.getElementById('inputOgTitle').value = '';
    document.getElementById('inputOgDescription').value = '';
    document.getElementById('inputOgImage').value = '';
    document.getElementById('inputTwitterTitle').value = '';
    document.getElementById('inputTwitterDescription').value = '';
    document.getElementById('inputTwitterImage').value = '';
}

function openEditModal(record) {
    document.getElementById('seoModalLabel').innerText = 'Edit Page SEO Configuration';
    document.getElementById('modalAction').value = 'edit';
    document.getElementById('recordId').value = record.id;
    
    // Populate form fields
    document.getElementById('inputPageUri').value = record.page_uri;
    document.getElementById('inputPageUri').readOnly = true; // Prevent URI editing once created
    document.getElementById('inputTitle').value = record.title || '';
    document.getElementById('inputDescription').value = record.description || '';
    document.getElementById('inputKeywords').value = record.keywords || '';
    document.getElementById('inputRobots').value = record.robots || 'index, follow';
    document.getElementById('inputCanonicalUrl').value = record.canonical_url || '';
    document.getElementById('inputOgTitle').value = record.og_title || '';
    document.getElementById('inputOgDescription').value = record.og_description || '';
    document.getElementById('inputOgImage').value = record.og_image || '';
    document.getElementById('inputTwitterTitle').value = record.twitter_title || '';
    document.getElementById('inputTwitterDescription').value = record.twitter_description || '';
    document.getElementById('inputTwitterImage').value = record.twitter_image || '';
    
    // Show modal
    var myModal = new bootstrap.Modal(document.getElementById('seoModal'));
    myModal.show();
}
</script>
</body>
</html>
