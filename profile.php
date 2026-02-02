<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
checkLogin();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    try {
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET name = ?, phone_number = ?, password = ? WHERE id = ?");
            $stmt->execute([$name, $phone, $hash, $user_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, phone_number = ? WHERE id = ?");
            $stmt->execute([$name, $phone, $user_id]);
        }
        $success = "Profile updated successfully!";
        // Update Session Name
        $_SESSION['name'] = $name;
    } catch (PDOException $e) {
        $error = "Error updating profile.";
    }
}

// Fetch User Data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card animate__animated animate__fadeInUp">
            <h2 class="text-neon-blue mb-4">Edit Profile</h2>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                    <small class="text-muted">Email cannot be changed.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone_number']); ?>" required>
                </div>
                
                <hr class="border-secondary my-4">
                <h5 class="text-white mb-3">Change Password</h5>
                <p class="text-muted small">Leave blank if you don't want to change it.</p>
                
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control" placeholder="New Password">
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary fw-bold">Save Changes</button>
                    <a href="dashboard.php" class="btn btn-outline-light mt-2">Back to Dashboard</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
