<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
redirectIfLoggedIn();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone_number']);
    $ktp = trim($_POST['ktp_number']);
    $sim = trim($_POST['sim_number']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic Validation
    if (empty($name) || empty($email) || empty($phone) || empty($ktp) || empty($sim) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->rowCount() > 0) {
                $error = "Email is already registered.";
            } else {
                // Hash Password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert User (Default role: user)
                $sql = "INSERT INTO users (name, email, phone_number, ktp_number, sim_number, password, role) VALUES (?, ?, ?, ?, ?, ?, 'user')";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$name, $email, $phone, $ktp, $sim, $hashed_password]);

                // Auto Login
                $user_id = $pdo->lastInsertId();
                $_SESSION['user_id'] = $user_id;
                $_SESSION['name'] = $name;
                $_SESSION['role'] = 'user';
                $_SESSION['email'] = $email;

                header("Location: ../user/dashboard.php");
                exit();
            }
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}

include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="glass-card mt-5 mb-5 animate__animated animate__fadeInUp">
            <h2 class="text-center mb-4 text-neon-blue">Join The <span class="text-white">Future</span></h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger shadow-sm"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="number" name="phone_number" class="form-control" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">KTP Number</label>
                        <input type="number" name="ktp_number" class="form-control" value="<?php echo isset($ktp) ? htmlspecialchars($ktp) : ''; ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">SIM Number</label>
                    <input type="number" name="sim_number" class="form-control" value="<?php echo isset($sim) ? htmlspecialchars($sim) : ''; ?>" required>
                    <div class="form-text text-white-50">Drivers License Number</div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2">Create Account</button>
            </form>
            
            <div class="mt-4 text-center">
                <p class="text-white-50">Already have an account? <a href="login.php" class="text-neon-blue text-decoration-none">Login here</a></p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
