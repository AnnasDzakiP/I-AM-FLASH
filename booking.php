<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
checkLogin();
include '../includes/header.php';

if (!isset($_GET['vehicle_id'])) {
    header("Location: vehicles.php");
    exit();
}

$vehicle_id = $_GET['vehicle_id'];
$user_id = $_SESSION['user_id'];

// Fetch Vehicle
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->execute([$vehicle_id]);
$vehicle = $stmt->fetch();

if (!$vehicle || $vehicle['status'] != 'available') {
    echo "<div class='alert alert-danger'>Vehicle not available.</div>";
    include '../includes/footer.php';
    exit();
}

// Handle Booking Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $start_date = $_POST['start_date'];
    $duration = (int)$_POST['duration'];
    $total_price = $vehicle['rental_price'] * $duration;
    
    // Calculate End Date
    $end_date = date('Y-m-d', strtotime($start_date . " + $duration days"));

    try {
        $pdo->beginTransaction();

        // 1. Create Rental - Removed 'return_date' as it is not in the schema viewed in step 250 (lines 31-43)
        $sql = "INSERT INTO rentals (user_id, vehicle_id, rental_date, duration_days, total_price, status) 
                VALUES (?, ?, ?, ?, ?, 'pending_payment')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $vehicle_id, $start_date, $duration, $total_price]);
        $rental_id = $pdo->lastInsertId();

        // 2. Update Vehicle Status
        // $pdo->prepare("UPDATE vehicles SET status = 'rented' WHERE id = ?")->execute([$vehicle_id]);
        // Actually, we don't mark as rented until Payment is confirmed or Admin approves. 
        // Keeping it 'available' but maybe add a check mechanism later? 
        // For now, let's keep it simple: Status stays available until Admin makes it active/confirmed.

        $pdo->commit();
        
        // Redirect to Payment
        header("Location: payments.php?rental_id=" . $rental_id);
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Booking Error: " . $e->getMessage();
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="glass-card animate__animated animate__zoomIn">
            <h2 class="text-neon-blue mb-4">Book Your Ride</h2>
            
            <div class="d-flex align-items-center mb-4 p-3 border border-secondary rounded">
                <img src="../assets/images/<?php echo htmlspecialchars($vehicle['image']); ?>" class="rounded me-3" style="width: 100px; height: 70px; object-fit: cover;">
                <div>
                    <h4 class="mb-0 text-white"><?php echo htmlspecialchars($vehicle['vehicle_name']); ?></h4>
                    <p class="mb-0 text-white-50">Rp <?php echo number_format($vehicle['rental_price'], 0, ',', '.'); ?> / day</p>
                </div>
            </div>

            <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <form method="POST" id="bookingForm">
                <div class="mb-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" id="startDate" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Duration (Days)</label>
                    <input type="range" name="duration" id="duration" class="form-range" min="1" max="30" value="1" oninput="updatePrice()">
                    <div class="text-center fw-bold"><span id="daysDisplay">1</span> Days</div>
                </div>

                <div class="border-top border-secondary pt-3 mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fs-5 text-muted">Total Price</span>
                        <span class="fs-2 fw-bold text-neon-green" id="totalPrice">Rp <?php echo number_format($vehicle['rental_price'], 0, ',', '.'); ?></span>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold">Proceed to Payment</button>
                    <a href="vehicle_detail.php?id=<?php echo $vehicle_id; ?>" class="btn btn-outline-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const pricePerDay = <?php echo $vehicle['rental_price']; ?>;
    
    function updatePrice() {
        const duration = document.getElementById('duration').value;
        document.getElementById('daysDisplay').innerText = duration;
        
        const total = duration * pricePerDay;
        document.getElementById('totalPrice').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    // Set default date to today
    document.getElementById('startDate').valueAsDate = new Date();
</script>

<?php include '../includes/footer.php'; ?>
