<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
checkLogin();
include '../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$rental_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch Rental Details
try {
    $stmt = $pdo->prepare("SELECT r.*, v.vehicle_name, v.image, v.plate_number, v.vehicle_type 
                           FROM rentals r 
                           JOIN vehicles v ON r.vehicle_id = v.id 
                           WHERE r.id = ? AND r.user_id = ?");
    $stmt->execute([$rental_id, $user_id]);
    $rental = $stmt->fetch();

    if (!$rental) {
        echo "<div class='alert alert-danger'>Rental not found.</div>";
        include '../includes/footer.php';
        exit();
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-neon-blue">Rental Details #<?php echo $rental['id']; ?></h2>
            <a href="dashboard.php" class="btn btn-outline-light"><i class="fas fa-arrow-left me-2"></i> Back</a>
        </div>

        <div class="row">
            <div class="col-md-8">
                <!-- Vehicle Info -->
                <div class="glass-card mb-4">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                             <img src="../assets/images/<?php echo htmlspecialchars($rental['image']); ?>" class="img-fluid rounded shadow-sm">
                        </div>
                        <div class="col-md-8">
                            <h3><?php echo htmlspecialchars($rental['vehicle_name']); ?></h3>
                            <p class="mb-1"><span class="text-muted">Plate Number:</span> <?php echo htmlspecialchars($rental['plate_number']); ?></p>
                            <p class="mb-1"><span class="text-muted">Type:</span> <?php echo ucfirst($rental['vehicle_type']); ?></p>
                            <hr class="border-secondary">
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted">Start Date</small>
                                    <p class="fw-bold"><?php echo date('d M Y', strtotime($rental['rental_date'])); ?></p>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Duration</small>
                                    <p class="fw-bold"><?php echo $rental['duration_days']; ?> Days</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Flow -->
                <div class="glass-card mb-4">
                    <h5 class="mb-4">Rental Status</h5>
                    <div class="position-relative m-4">
                        <div class="progress" style="height: 2px;">
                            <div class="progress-bar bg-neon-blue" role="progressbar" style="width: 
                            <?php 
                                switch($rental['status']) {
                                    case 'pending_payment': echo '20%'; break;
                                    case 'paid': echo '40%'; break;
                                    case 'confirmed': echo '60%'; break;
                                    case 'active':
                                    case 'ongoing':   // handling both enum variants if exists
                                    case 'picked_up': echo '80%'; break;
                                    case 'completed': echo '100%'; break;
                                    default: echo '0%';
                                }
                            ?>;"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-n2 position-absolute w-100 top-0 start-0 translate-middle-y">
                            <!-- Helper function for active dot -->
                            <?php 
                            function getStatusDot($current, $target) {
                                $order = ['pending_payment', 'paid', 'confirmed', 'active', 'completed'];
                                // Simplified mapping for visuals
                                // In real app, robust comparison needed
                                $map = [
                                    'pending_payment' => 1, 'paid' => 2, 'confirmed' => 3, 
                                    'picked_up' => 4, 'active' => 4, 'ongoing' => 4, 
                                    'completed' => 5, 'cancelled' => 0
                                ];
                                $cVal = $map[$current] ?? 0;
                                $tVal = $map[$target] ?? 0;
                                
                                $class = ($cVal >= $tVal) ? 'bg-primary border-primary' : 'bg-secondary border-secondary';
                                return "<div class='rounded-circle $class border border-2' style='width: 15px; height: 15px;'></div>";
                            }
                            ?>
                            <?php echo getStatusDot($rental['status'], 'pending_payment'); ?>
                            <?php echo getStatusDot($rental['status'], 'paid'); ?>
                            <?php echo getStatusDot($rental['status'], 'confirmed'); ?>
                            <?php echo getStatusDot($rental['status'], 'active'); ?>
                            <?php echo getStatusDot($rental['status'], 'completed'); ?>
                        </div>
                        <div class="d-flex justify-content-between mt-3 text-small text-muted" style="font-size: 0.8rem;">
                            <span>Pending</span>
                            <span>Paid</span>
                            <span>Confirmed</span>
                            <span>Active</span>
                            <span>Completed</span>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <h4 class="text-white"><?php echo strtoupper(str_replace('_', ' ', $rental['status'])); ?></h4>
                        <?php if ($rental['status'] == 'pending_payment'): ?>
                            <p class="text-warning">Please complete your payment.</p>
                            <a href="payments.php?rental_id=<?php echo $rental['id']; ?>" class="btn btn-warning">Pay Now</a>
                        <?php elseif ($rental['status'] == 'active'): ?>
                            <p class="text-success">Enjoy your ride! Drive safely.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Payment Info -->
                <div class="glass-card mb-4">
                    <h5 class="mb-3">Payment Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Price</span>
                        <span class="fw-bold">Rp <?php echo number_format($rental['total_price'], 0, ',', '.'); ?></span>
                    </div>
                    
                    <?php if ($rental['status'] != 'pending_payment' && $rental['status'] != 'cancelled'): ?>
                        <div class="d-grid mt-4">
                            <a href="receipt.php?id=<?php echo $rental['id']; ?>" target="_blank" class="btn btn-outline-light"><i class="fas fa-print me-2"></i> Download Receipt</a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Support -->
                <div class="glass-card">
                     <h5 class="mb-3">Need Help?</h5>
                     <p class="small text-muted">Having trouble with your rental? Contact our support team.</p>
                     <div class="d-grid">
                         <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success"><i class="fab fa-whatsapp me-2"></i> Chat Support</a>
                     </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
