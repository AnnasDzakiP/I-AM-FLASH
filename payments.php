<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
checkLogin();
include '../includes/header.php';

$rental_id = $_GET['rental_id'] ?? null;
$error = '';
$success = '';

// If Rental ID Provided -> Payment Mode
if ($rental_id) {
    // Fetch Rental Info
    $stmt = $pdo->prepare("SELECT r.*, v.vehicle_name 
                           FROM rentals r 
                           JOIN vehicles v ON r.vehicle_id = v.id 
                           WHERE r.id = ? AND r.user_id = ?");
    $stmt->execute([$rental_id, $_SESSION['user_id']]);
    $rental = $stmt->fetch();

    if (!$rental) {
        echo "<div class='alert alert-danger'>Invalid Rental.</div>";
        include '../includes/footer.php';
        exit();
    }

    // Handle Submission
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $method = $_POST['payment_method'];
        $amount = $rental['total_price']; // Ensuring full payment
        
        try {
            $pdo->beginTransaction();
            
            // Insert Payment
            $sql = "INSERT INTO payments (rental_id, amount, payment_method, payment_status, payment_date) 
                    VALUES (?, ?, ?, 'pending', NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$rental_id, $amount, $method]);

            // Note: We don't change rental status here automatically to 'paid'. 
            // Admin must confirm the payment. OR, we can set rental to 'paid' if we assume auto-integration.
            // Following requirement: "Confirm payment button" in Admin implies Admin manual check.
            
            $pdo->commit();
            
            header("Location: rental_detail.php?id=$rental_id");
            exit();
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Payment failed: " . $e->getMessage();
        }
    }
} else {
    // If No ID -> List History Mode
    $stmt = $pdo->prepare("SELECT p.*, r.id as rental_ref, v.vehicle_name 
                           FROM payments p 
                           JOIN rentals r ON p.rental_id = r.id 
                           JOIN vehicles v ON r.vehicle_id = v.id 
                           WHERE r.user_id = ? 
                           ORDER BY p.payment_date DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $history = $stmt->fetchAll();
}
?>

<div class="row justify-content-center">
    <div class="col-md-9">
        
        <?php if ($rental_id && isset($rental)): ?>
            <!-- PAYMENT FORM -->
             <div class="glass-card animate__animated animate__fadeInUp">
                <h2 class="text-neon-blue mb-4">Complete Payment</h2>
                
                <div class="alert alert-info bg-transparent border-info text-info">
                    Please transfer the total amount to complete your booking for <strong><?php echo $rental['vehicle_name']; ?></strong>.
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <div class="p-3 border border-secondary rounded h-100">
                            <small class="text-muted">Bank Transfer</small>
                            <h4 class="text-white mt-1">BCA 123-456-7890</h4>
                            <p class="mb-0 text-white-50">a.n PT I AM FLASH INDONESIA</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="p-3 border border-secondary rounded h-100">
                            <small class="text-muted">Total Amount</small>
                            <h3 class="text-neon-green mt-1">Rp <?php echo number_format($rental['total_price'], 0, ',', '.'); ?></h3>
                        </div>
                    </div>
                </div>

                <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="">Select Method</option>
                            <option value="BCA Transfer">BCA Transfer</option>
                            <option value="Mandiri Transfer">Mandiri Transfer</option>
                            <option value="GoPay">GoPay</option>
                            <option value="OVO">OVO</option>
                        </select>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-success btn-lg">Confirmation Payment</button>
                        <a href="rental_detail.php?id=<?php echo $rental_id; ?>" class="btn btn-outline-light">Pay Later</a>
                    </div>
                </form>
             </div>

        <?php elseif(isset($history)): ?>
            <!-- HISTORY LIST -->
            <h2 class="text-white mb-4">Payment History</h2>
            <div class="glass-card">
                <?php if(empty($history)): ?>
                    <p class="text-center text-white-50">No payment history found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table text-white align-middle">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Vehicle</th>
                                    <th>Method</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($history as $h): ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($h['payment_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($h['vehicle_name']); ?></td>
                                    <td><?php echo $h['payment_method']; ?></td>
                                    <td>Rp <?php echo number_format($h['amount'], 0, ',', '.'); ?></td>
                                    <td>
                                        <?php if($h['payment_status'] == 'paid'): ?>
                                            <span class="badge bg-success">Success</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
