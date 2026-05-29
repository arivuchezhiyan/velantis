<?php
require_once 'header.php';
require_once 'side-bar.php';
require_once 'secure/db_connect.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Basic validation
    if (empty($username) || empty($password)) {
        $error = "Username and Password are required.";
    } else {
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username already exists.";
        } else {
            // Insert
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $uiq_id = generate_uiq_id($conn);
            $insert = $conn->prepare("INSERT INTO users (username, email, password, role, uiq_id) VALUES (?, ?, ?, ?, ?)");
            $insert->bind_param("sssss", $username, $email, $hash, $role, $uiq_id);

            if ($insert->execute()) {
                $success = "User created successfully. UIQ ID: " . $uiq_id;
            } else {
                $error = "Database error: " . $conn->error;
            }
            $insert->close();
        }
        $stmt->close();
    }
}
?>

<main class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="d-flex align-items-center mb-4">
                    <a href="users.php" class="btn btn-outline-secondary me-3"><i class="fas fa-arrow-left"></i></a>
                    <h3 class="fw-bold mb-0">Create New User</h3>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if (isset($success)): ?>
                    <div class="alert alert-success">
                        <?php echo $success; ?>
                        <a href="users.php" class="alert-link">Return to list</a>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" 
                                    pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                                    title="Please enter a valid email address" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-select">
                                    <option value="Admin">Admin</option>
                                    <option value="User">User</option>

                                </select>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Create User</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
</body>

</html>