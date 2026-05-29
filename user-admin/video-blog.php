<?php
session_start();
require_once 'secure/db_connect.php';

/* ADD VIDEO */
if (isset($_POST['add_video'])) {
    $title = trim($_POST['video_title']);
    $url = trim($_POST['video_url']);
    $description = trim($_POST['video_description']);
    $status = intval($_POST['status']);

    if ($title != "" && $url != "") {
        $stmt = $conn->prepare("INSERT INTO video_blogs (video_title, video_url, video_description, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $title, $url, $description, $status);

        if ($stmt->execute()) {
            header("Location: video-blog.php?msg=added");
            exit;
        }
    }

    header("Location: video-blog.php?msg=error");
    exit;
}

/* DELETE VIDEO */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM video_blogs WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: video-blog.php?msg=deleted");
        exit;
    }

    header("Location: video-blog.php?msg=error");
    exit;
}

/* ACTIVATE / DEACTIVATE */
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    if ($_GET['action'] == "activate") {
        $status = 1;
    } elseif ($_GET['action'] == "deactivate") {
        $status = 0;
    } else {
        header("Location: video-blog.php?msg=error");
        exit;
    }

    $stmt = $conn->prepare("UPDATE video_blogs SET status = ? WHERE id = ?");
    $stmt->bind_param("ii", $status, $id);

    if ($stmt->execute()) {
        header("Location: video-blog.php?msg=status");
        exit;
    }

    header("Location: video-blog.php?msg=error");
    exit;
}

/* FETCH VIDEOS */
$videos = $conn->query("SELECT * FROM video_blogs ORDER BY id DESC");

require_once 'header.php';
require_once 'side-bar.php';
?>

<main class="main-content">
    <div class="container-fluid">

        <h3 class="fw-bold mb-4">Video Blog Management</h3>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] == 'error'): ?>
                <div class="alert alert-danger">Something went wrong. Please try again.</div>
            <?php else: ?>
                <div class="alert alert-success">Action completed successfully.</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Add Video Blog</h5>
            </div>

            <div class="card-body">
                <form method="POST">
                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Video Title</label>
                            <input type="text" name="video_title" class="form-control" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">YouTube Video URL</label>
                            <input type="url" name="video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=..." required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-2 mb-3 d-flex align-items-end">
                            <button type="submit" name="add_video" class="btn btn-primary w-100">
                                Add Video
                            </button>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="video_description" class="form-control" rows="3"></textarea>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <?php if ($videos && $videos->num_rows > 0): ?>
                <?php while ($row = $videos->fetch_assoc()): ?>

                    <div class="col-md-6 col-xl-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">

                                <h5><?php echo htmlspecialchars($row['video_title']); ?></h5>

                                <p class="text-muted small">
                                    <?php echo htmlspecialchars($row['video_description']); ?>
                                </p>

                                <?php if ($row['status'] == 1): ?>
                                    <span class="badge bg-success mb-3">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-warning mb-3">Inactive</span>
                                <?php endif; ?>

                                <div class="d-flex justify-content-between mt-3">

                                    <?php if ($row['status'] == 1): ?>
                                        <a href="video-blog.php?id=<?php echo $row['id']; ?>&action=deactivate"
                                           class="btn btn-sm btn-outline-warning">
                                            Deactivate
                                        </a>
                                    <?php else: ?>
                                        <a href="video-blog.php?id=<?php echo $row['id']; ?>&action=activate"
                                           class="btn btn-sm btn-outline-success">
                                            Activate
                                        </a>
                                    <?php endif; ?>

                                    <a href="video-blog.php?delete=<?php echo $row['id']; ?>"
                                       onclick="return confirm('Delete this video?')"
                                       class="btn btn-sm btn-outline-danger">
                                        Delete
                                    </a>

                                </div>

                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-md-12">
                    <div class="alert alert-info">No videos found.</div>
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>
