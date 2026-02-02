<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
checkLogin();

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$rental_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("SELECT r.*, u.name as user_name, v.vehicle_name, v.plate_number 
                           FROM rentals r 
                           JOIN vehicles v ON r.vehicle_id = v.id 
                           JOIN users u ON r.user_id = u.id 
                           WHERE r.id = ? AND r.user_id = ?");
    $stmt->execute([$rental_id, $user_id]);
    $rental = $stmt->fetch();

    if (!$rental) {
        die("Receipt not found.");
    }
} catch (PDOException $e) {
    die("Error");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt #<?php echo $rental['id']; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; background: #eee; padding: 40px; }
        .receipt { max-width: 400px; margin: 0 auto; background: #fff; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { text-align: center; border-bottom: 2px dashed #000; padding-bottom: 10px; margin-bottom: 20px; }
        .row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .total { border-top: 2px dashed #000; padding-top: 10px; font-weight: bold; font-size: 1.2em; }
        .footer { text-align: center; margin-top: 20px; font-size: 0.8em; }
        @media print { body { background: none; } .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt">
        <div class="header">
            <h2>I AM FLASH</h2>
            <p>Electric Vehicle Rental</p>
            <p>Receipt #<?php echo $rental['id']; ?></p>
        </div>
        
        <div class="row">
            <span>Customer:</span>
            <span><?php echo htmlspecialchars($rental['user_name']); ?></span>
        </div>
        <div class="row">
            <span>Date:</span>
            <span><?php echo date('d/m/Y H:i'); ?></span>
        </div>
        <br>
        <div class="row">
            <span>Vehicle:</span>
            <span><?php echo htmlspecialchars($rental['vehicle_name']); ?></span>
        </div>
        <div class="row">
            <span>Plate:</span>
            <span><?php echo htmlspecialchars($rental['plate_number']); ?></span>
        </div>
        <div class="row">
            <span>Duration:</span>
            <span><?php echo $rental['duration_days']; ?> Days</span>
        </div>
        
        <br>
        <div class="row total">
            <span>TOTAL PAiD:</span>
            <span>Rp <?php echo number_format($rental['total_price'], 0, ',', '.'); ?></span>
        </div>
        
        <div class="footer">
            <p>Thank you for riding with zero emissions!</p>
            <p>iamflash.com</p>
        </div>
        
        <button class="no-print" onclick="window.print()" style="width: 100%; margin-top: 20px; padding: 10px; cursor: pointer;">Print Receipt</button>
    </div>
</body>
</html>
