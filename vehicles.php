<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
checkLogin();
include '../includes/header.php';

// Filter Parameters
$search = $_GET['search'] ?? '';
$type = $_GET['type'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';

// Build Query
$sql = "SELECT * FROM vehicles WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND vehicle_name LIKE ?";
    $params[] = "%$search%";
}
if ($type) {
    $sql .= " AND vehicle_type = ?";
    $params[] = $type;
}
if ($min_price) {
    $sql .= " AND rental_price >= ?";
    $params[] = $min_price;
}
if ($max_price) {
    $sql .= " AND rental_price <= ?";
    $params[] = $max_price;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$vehicles = $stmt->fetchAll();
?>

<div class="row">
    <!-- Filters Sidebar -->
    <div class="col-md-3 mb-4 animate__animated animate__fadeInLeft">
        <div class="glass-card mb-3">
            <h5 class="mb-3 text-neon-blue"><i class="fas fa-filter me-2"></i> Filters</h5>
            <form action="" method="GET">
                <div class="mb-3">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Vehicle Name" value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="car" <?php if($type=='car') echo 'selected'; ?>>Car</option>
                        <option value="motorcycle" <?php if($type=='motorcycle') echo 'selected'; ?>>Motorcycle</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Price Range</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="number" name="min_price" class="form-control" placeholder="Min" value="<?php echo htmlspecialchars($min_price); ?>">
                        </div>
                        <div class="col-6">
                            <input type="number" name="max_price" class="form-control" placeholder="Max" value="<?php echo htmlspecialchars($max_price); ?>">
                        </div>
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                    <a href="vehicles.php" class="btn btn-outline-light">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Vehicle List -->
    <div class="col-md-9 animate__animated animate__fadeInRight">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white">Available Vehicles</h2>
            <span class="badge bg-secondary"><?php echo count($vehicles); ?> Results</span>
        </div>

        <div class="row g-4">
            <?php if (empty($vehicles)): ?>
                <div class="col-12 text-center py-5">
                    <h4 class="text-white-50">No vehicles found matching your criteria.</h4>
                </div>
            <?php else: ?>
                <?php foreach ($vehicles as $row): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="glass-card h-100 vehicle-card p-0">
                            <div class="vehicle-img-wrapper">
                                <img src="../assets/images/<?php echo htmlspecialchars($row['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($row['vehicle_name']); ?>"
                                     onerror="this.src='https://via.placeholder.com/400x250/1a1a2e/ffffff?text=<?php echo urlencode($row['vehicle_name']); ?>'">
                            </div>
                            <div class="p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary rounded-pill"><?php echo strtoupper($row['vehicle_type']); ?></span>
                                    <span class="badge <?php echo $row['status'] == 'available' ? 'bg-success' : 'bg-secondary'; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </div>
                                <h5 class="fw-bold mb-1 text-truncate"><?php echo htmlspecialchars($row['vehicle_name']); ?></h5>
                                <div class="mb-3 small">
                                    <div class="d-flex justify-content-between text-white-50">
                                        <span><i class="fas fa-id-card me-1"></i> <?php echo $row['plate_number']; ?></span>
                                        <span><i class="fas fa-bolt text-warning me-1"></i> <?php echo $row['battery_remaining']; ?>%</span>
                                    </div>
                                    <div class="d-flex justify-content-between text-white-50">
                                        <span><i class="fas fa-battery-full text-success me-1"></i> <?php echo $row['total_kwh']; ?> kWh</span>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-end mt-auto">
                                    <div>
                                        <small class="text-muted">Daily Rate</small>
                                        <h5 class="mb-0 text-neon-blue">Rp <?php echo number_format($row['rental_price'], 0, ',', '.'); ?></h5>
                                    </div>
                                    <a href="vehicle_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-light">View Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
