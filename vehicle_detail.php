<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
checkLogin();
include '../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: vehicles.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->execute([$id]);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    echo "<div class='alert alert-danger'>Vehicle not found.</div>";
    include '../includes/footer.php';
    exit();
}
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <a href="vehicles.php" class="btn btn-outline-light mb-4"><i class="fas fa-arrow-left me-2"></i> Back to Fleet</a>
        
        <div class="glass-card mb-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="vehicle-img-wrapper" style="height: 350px;">
                        <img src="../assets/images/<?php echo htmlspecialchars($vehicle['image']); ?>" 
                             alt="<?php echo htmlspecialchars($vehicle['vehicle_name']); ?>"
                             onerror="this.src='https://via.placeholder.com/600x400/1a1a2e/ffffff?text=<?php echo urlencode($vehicle['vehicle_name']); ?>'">
                    </div>
                </div>
                <div class="col-md-6 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-primary rounded-pill fs-6"><?php echo strtoupper($vehicle['vehicle_type']); ?></span>
                        <span class="badge <?php echo $vehicle['status'] == 'available' ? 'bg-success' : 'bg-secondary'; ?> fs-6">
                            <?php echo ucfirst($vehicle['status']); ?>
                        </span>
                    </div>
                    
                    <h1 class="display-6 fw-bold mb-2"><?php echo htmlspecialchars($vehicle['vehicle_name']); ?></h1>
                    <p class="text-neon-blue fs-4 fw-bold mb-4">Rp <?php echo number_format($vehicle['rental_price'], 0, ',', '.'); ?> <span class="fs-6 text-white-50 fw-normal">/ day</span></p>

                    <h5 class="mb-3 text-white-50 border-bottom border-secondary pb-2">Specifications</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-id-card fa-2x text-muted me-3"></i>
                                <div>
                                    <small class="text-white-50 d-block">Plate Number</small>
                                    <span class="fw-bold"><?php echo htmlspecialchars($vehicle['plate_number']); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-battery-three-quarters fa-2x text-success me-3"></i>
                                <div>
                                    <small class="text-white-50 d-block">Battery Level</small>
                                    <span class="fw-bold"><?php echo $vehicle['battery_remaining']; ?>%</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-bolt fa-2x text-warning me-3"></i>
                                <div>
                                    <small class="text-white-50 d-block">Capacity</small>
                                    <span class="fw-bold"><?php echo $vehicle['total_kwh']; ?> kWh</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-charging-station fa-2x text-info me-3"></i>
                                <div>
                                    <small class="text-white-50 d-block">Charger Type</small>
                                    <span class="fw-bold"><?php echo ($vehicle['vehicle_type'] == 'car') ? 'CCS2 / Type 2' : 'Portable / Swap'; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if ($vehicle['status'] == 'available'): ?>
                        <div class="d-grid">
                            <!-- Link to Step 7 (Booking) -->
                            <a href="booking.php?vehicle_id=<?php echo $vehicle['id']; ?>" class="btn btn-primary btn-lg fw-bold">Rent Now</a>
                        </div>
                    <?php else: ?>
                        <div class="d-grid">
                            <button class="btn btn-secondary btn-lg" disabled>Currently Unavailable</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
