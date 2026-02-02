<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
checkLogin();
include '../includes/header.php';

$user_id = $_SESSION['user_id'];

// Fetch Stats
$stats = [
    'active' => 0,
    'total' => 0,
    'pending' => 0,
    'completed' => 0
];

try {
    $stmt = $pdo->prepare("SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status IN ('approved', 'ongoing', 'picked_up', 'active') THEN 1 ELSE 0 END) as active,
        SUM(CASE WHEN status = 'pending_payment' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
        FROM rentals WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch();
    if ($result) {
        $stats = $result;
    }
} catch (PDOException $e) {
    // Handle error silently or log
}

// Fetch Recent Rentals
$recent_rentals = [];
try {
    $stmt = $pdo->prepare("SELECT r.*, v.vehicle_name, v.image 
                           FROM rentals r 
                           JOIN vehicles v ON r.vehicle_id = v.id 
                           WHERE r.user_id = ? 
                           ORDER BY r.created_at DESC LIMIT 5");
    $stmt->execute([$user_id]);
    $recent_rentals = $stmt->fetchAll();
} catch (PDOException $e) {
    // Handle error
}
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="mb-3 text-neon-blue">Dashboard</h2>
        <p class="text-white-50">Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?>!</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-5 g-4">
    <div class="col-md-3">
        <div class="glass-card text-center h-100 p-4">
            <h1 class="display-4 fw-bold text-primary"><?php echo $stats['active']; ?></h1>
            <p class="text-muted mb-0">Active Rentals</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card text-center h-100 p-4">
            <h1 class="display-4 fw-bold text-white"><?php echo $stats['total']; ?></h1>
            <p class="text-muted mb-0">Total History</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card text-center h-100 p-4">
            <h1 class="display-4 fw-bold text-warning"><?php echo $stats['pending']; ?></h1>
            <p class="text-muted mb-0">Waiting Payment</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card text-center h-100 p-4">
            <h1 class="display-4 fw-bold text-success"><?php echo $stats['completed']; ?></h1>
            <p class="text-muted mb-0">Completed</p>
        </div>
    </div>
</div>

<div class="row">
    <!-- Quick Access -->
    <div class="col-md-3 mb-4">
        <div class="glass-card h-100">
            <h5 class="mb-4 text-neon-green">Quick Access</h5>
            <div class="d-grid gap-3">
                <a href="vehicles.php" class="btn btn-outline-light text-start"><i class="fas fa-car me-2"></i> Browse Vehicles</a>
                <a href="payments.php" class="btn btn-outline-light text-start"><i class="fas fa-history me-2"></i> Payment History</a>
                <a href="profile.php" class="btn btn-outline-light text-start"><i class="fas fa-user-edit me-2"></i> Edit Profile</a>
                <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-outline-warning text-start"><i class="fas fa-headset me-2"></i> Help Center</a>
            </div>
        </div>
    </div>

    <!-- Recent Rentals -->
    <div class="col-md-9">
        <div class="glass-card">
            <h5 class="mb-4">Recent Rentals</h5>
            <?php if (empty($recent_rentals)): ?>
                <p class="text-white-50 text-center py-5">No rental history found. <a href="../index.php#vehicles" class="text-neon-blue">Start renting now!</a></p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover text-white align-middle">
                        <thead>
                            <tr>
                                <th>Vehicle</th>
                                <th>Date</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_rentals as $rental): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="../assets/images/<?php echo htmlspecialchars($rental['image']); ?>" class="rounded me-3" style="width: 50px; height: 35px; object-fit: cover;">
                                            <span><?php echo htmlspecialchars($rental['vehicle_name']); ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($rental['rental_date'])); ?></td>
                                    <td>Rp <?php echo number_format($rental['total_price'], 0, ',', '.'); ?></td>
                                    <td>
                                        <?php
                                        $statusClass = 'bg-secondary';
                                        if ($rental['status'] == 'pending_payment') $statusClass = 'bg-warning text-dark';
                                        elseif ($rental['status'] == 'active' || $rental['status'] == 'ongoing') $statusClass = 'bg-primary';
                                        elseif ($rental['status'] == 'completed') $statusClass = 'bg-success';
                                        elseif ($rental['status'] == 'cancelled') $statusClass = 'bg-danger';
                                        ?>
                                        <span class="badge <?php echo $statusClass; ?>"><?php echo ucfirst(str_replace('_', ' ', $rental['status'])); ?></span>
                                    </td>
                                    <td>
                                        <a href="rental_detail.php?id=<?php echo $rental['id']; ?>" class="btn btn-sm btn-outline-light">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
