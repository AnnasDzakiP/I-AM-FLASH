<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
checkAdmin();

// Handle Status Updates
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    $new_status = '';

    if ($action == 'approve') $new_status = 'approved'; 
    if ($action == 'pickup') $new_status = 'active'; // Rental starts
    if ($action == 'complete') $new_status = 'completed';
    if ($action == 'reject') $new_status = 'cancelled'; // Reject/Cancel

    if ($new_status) {
        $stmt = $pdo->prepare("UPDATE rentals SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $id]);
        
        // If completed or cancelled, make vehicle available
        if ($new_status == 'completed' || $new_status == 'cancelled') {
             $vStmt = $pdo->prepare("SELECT vehicle_id FROM rentals WHERE id = ?");
             $vStmt->execute([$id]);
             $vid = $vStmt->fetchColumn();
             $pdo->prepare("UPDATE vehicles SET status = 'available' WHERE id = ?")->execute([$vid]);
        }
    }
    header("Location: rentals.php");
    exit();
}

include '../includes/header.php';

$rentals = $pdo->query("SELECT r.*, u.name as user_name, v.vehicle_name 
                        FROM rentals r 
                        JOIN users u ON r.user_id = u.id 
                        JOIN vehicles v ON r.vehicle_id = v.id 
                        ORDER BY r.created_at DESC")->fetchAll();
?>

<div class="row">
    <div class="col-12">
        <h2 class="text-white mb-4">Rental Management</h2>
        
        <div class="glass-card">
            <div class="table-responsive">
                <table class="table text-white align-middle">
                    <thead>
                        <tr>
                            <th>Rental ID</th>
                            <th>User Name</th>
                            <th>Vehicle Name</th>
                            <th>Rental Date</th>
                            <th>Duration</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rentals as $r): ?>
                        <tr>
                            <td>#<?php echo $r['id']; ?></td>
                            <td><?php echo htmlspecialchars($r['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($r['vehicle_name']); ?></td>
                            <td><?php echo date('d M Y', strtotime($r['rental_date'])); ?></td>
                            <td><?php echo $r['duration_days']; ?> Days</td>
                            <td>Rp <?php echo number_format($r['total_price'], 0, ',', '.'); ?></td>
                            <td>
                                <?php
                                $statusClass = 'bg-secondary';
                                if ($r['status'] == 'pending_payment') $statusClass = 'bg-warning text-dark';
                                elseif ($r['status'] == 'paid' || $r['status'] == 'approved') $statusClass = 'bg-info';
                                elseif ($r['status'] == 'active') $statusClass = 'bg-primary';
                                elseif ($r['status'] == 'completed') $statusClass = 'bg-success';
                                elseif ($r['status'] == 'cancelled') $statusClass = 'bg-danger';
                                elseif ($r['status'] == 'confirmed') $statusClass = 'bg-info';
                                ?>
                                <span class="badge <?php echo $statusClass; ?>"><?php echo ucfirst(str_replace('_', ' ', $r['status'])); ?></span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <?php if ($r['status'] == 'pending_payment' || $r['status'] == 'paid' || $r['status'] == 'confirmed'): ?>
                                        <?php if ($r['status'] != 'confirmed' && $r['status'] != 'approved'): ?>
                                            <!-- Logic: If Pending, Admin can Approve (skip payment technically, manually) or Reject -->
                                            <a href="?action=approve&id=<?php echo $r['id']; ?>" class="btn btn-success" title="Approve"><i class="fas fa-check"></i> Approve</a>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                    <?php if ($r['status'] == 'approved' || $r['status'] == 'confirmed'): ?>
                                         <a href="?action=pickup&id=<?php echo $r['id']; ?>" class="btn btn-primary" title="Pickup / Start"><i class="fas fa-key"></i> Pickup</a>
                                    <?php endif; ?>
                                    
                                    <?php if ($r['status'] == 'active'): ?>
                                         <a href="?action=complete&id=<?php echo $r['id']; ?>" class="btn btn-success" title="Complete"><i class="fas fa-flag-checkered"></i> Complete</a>
                                    <?php endif; ?>

                                    <?php if ($r['status'] != 'completed' && $r['status'] != 'cancelled'): ?>
                                        <a href="?action=reject&id=<?php echo $r['id']; ?>" class="btn btn-danger" title="Reject / Cancel" onclick="return confirm('Reject/Cancel this rental?')"><i class="fas fa-times"></i> Reject</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
