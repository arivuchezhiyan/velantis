<?php
require_once 'header.php';
require_once 'side-bar.php';
require_once 'secure/db_connect.php';
require_admin();

$msg = "";
$msg_type = "";

if (isset($_SESSION['gallery_msg'])) {
    $msg = $_SESSION['gallery_msg'];
    $msg_type = $_SESSION['gallery_msg_type'] ?? 'info';
    unset($_SESSION['gallery_msg'], $_SESSION['gallery_msg_type']);
}

/* Upload Gallery Image */
if (isset($_POST['upload_gallery'])) {

    $image_title = trim($_POST['image_title']);
    $status = isset($_POST['status']) ? intval($_POST['status']) : 1;

    if (!empty($_FILES['gallery_image']['name'])) {

        $uploadDir = "../velantisdermatology-img/gallery/";
        $dbPath = "velantisdermatology-img/gallery/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "", basename($_FILES['gallery_image']['name']));
        $targetFile = $uploadDir . $fileName;
        $imagePath = $dbPath . $fileName;

        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($fileType, $allowedTypes)) {

            if (move_uploaded_file($_FILES['gallery_image']['tmp_name'], $targetFile)) {

                $stmt = $conn->prepare("INSERT INTO gallery_images (image_title, image_path, status) VALUES (?, ?, ?)");
                $stmt->bind_param("ssi", $image_title, $imagePath, $status);

                if ($stmt->execute()) {
                    $msg = "Gallery image uploaded successfully!";
                    $msg_type = "success";
                } else {
                    $msg = "Database insert failed.";
                    $msg_type = "danger";
                }

                $stmt->close();

            } else {
                $msg = "Image upload failed.";
                $msg_type = "danger";
            }

        } else {
            $msg = "Only JPG, JPEG, PNG and WEBP files are allowed.";
            $msg_type = "danger";
        }

    } else {
        $msg = "Please choose an image.";
        $msg_type = "warning";
    }
}

/* Delete Gallery Image */
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {

    $delete_id = intval($_GET['delete']);

    $stmt_img = $conn->prepare("SELECT image_path FROM gallery_images WHERE id = ?");
    $stmt_img->bind_param("i", $delete_id);
    $stmt_img->execute();
    $stmt_img->bind_result($image_path);
    $stmt_img->fetch();
    $stmt_img->close();

    if (!empty($image_path) && file_exists("../" . $image_path)) {
        unlink("../" . $image_path);
    }

    $stmt = $conn->prepare("DELETE FROM gallery_images WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['gallery_msg'] = "Gallery image deleted successfully.";
    $_SESSION['gallery_msg_type'] = "danger";

    header("Location: gallery.php");
    exit;
}

/* Status Change */
if (isset($_GET['id']) && isset($_GET['status'])) {

    $id = intval($_GET['id']);
    $status = intval($_GET['status']);

    $stmt = $conn->prepare("UPDATE gallery_images SET status = ? WHERE id = ?");
    $stmt->bind_param("ii", $status, $id);
    $stmt->execute();
    $stmt->close();

    if ($status == 1) {
        $_SESSION['gallery_msg'] = "Gallery image activated successfully.";
        $_SESSION['gallery_msg_type'] = "success";
    } else {
        $_SESSION['gallery_msg'] = "Gallery image deactivated successfully.";
        $_SESSION['gallery_msg_type'] = "warning";
    }

    header("Location: gallery.php");
    exit;
}

/* Fetch Gallery */
$gallery = [];
$sql = "SELECT * FROM gallery_images ORDER BY id DESC";
$res = $conn->query($sql);

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $gallery[] = $row;
    }
}
?>

<main class="main-content">
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Gallery Management</h3>
        </div>

        <?php if (!empty($msg)): ?>
            <div class="alert alert-<?php echo $msg_type; ?>">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Upload New Gallery Image</h5>
            </div>

            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Image Title</label>
                            <input type="text" name="image_title" class="form-control" placeholder="Enter image title" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Gallery Image</label>
                            <input type="file" name="gallery_image" class="form-control" accept="image/*" required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-2 mb-3 d-flex align-items-end">
                            <button type="submit" name="upload_gallery" class="btn btn-primary w-100">
                                <i class="fas fa-upload me-1"></i> Upload
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <?php if (empty($gallery)): ?>
            <div class="alert alert-info">No gallery images found.</div>
        <?php else: ?>

            <div class="row">
                <?php foreach ($gallery as $item): ?>
                    <div class="col-md-6 col-xl-4 mb-4">
                        <div class="card h-100">

                            <div style="height:220px; overflow:hidden; background:#f8f9fa;">
                                <img src="../<?php echo htmlspecialchars($item['image_path']); ?>"
                                     style="width:100%; height:100%; object-fit:cover;"
                                     onerror="this.src='https://via.placeholder.com/400x220?text=No+Image'">
                            </div>

                            <div class="card-body">
                                <h5 class="card-title fw-bold">
                                    <?php echo htmlspecialchars($item['image_title']); ?>
                                </h5>

                                <p class="text-muted small mb-2">
                                    <?php echo htmlspecialchars($item['image_path']); ?>
                                </p>

                                <div class="mb-3">
                                    <?php if ($item['status'] == 1): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Inactive</span>
                                    <?php endif; ?>
                                </div>

                                <div class="d-flex justify-content-between">

                                     <?php if ($item['status'] == 1): ?>
                                       <a href="gallery.php?id=<?php echo $item['id']; ?>&status=0"
   class="btn btn-sm btn-outline-warning"
   onclick="return confirm('Are you sure you want to deactivate this image?');">
   Deactivate
 </a>
                                     <?php else: ?>
                                       <a href="gallery.php?id=<?php echo $item['id']; ?>&status=1"
   class="btn btn-sm btn-outline-success"
   onclick="return confirm('Are you sure you want to activate this image?');">
   Activate
 </a>    
                                     <?php endif; ?>

                                   <a href="gallery.php?delete=<?php echo $item['id']; ?>"
   class="btn btn-sm btn-outline-danger"
   onclick="return confirm('Are you sure you want to delete this image?');">
   <i class="fas fa-trash-alt me-1"></i> Delete
 </a>
                                </div>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

    </div>
</main>