<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
checkAdmin();

// Headers for Download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="IAMFLASH_Report_' . date('Y-m-d') . '.csv"');

// Open Output Stream
$output = fopen('php://output', 'w');

// Add Column Headers
fputcsv($output, ['Month', 'Total Rentals', 'Total Revenue (Rp)', 'Top Vehicle']);

// Fetch Summary Data Grouped by Month
// Note: This is a simplified report generator for demo purposes
$months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

foreach ($months as $index => $month) {
    $month_num = $index + 1;
    
    // Rentals Count
    $rentals = $pdo->query("SELECT COUNT(*) FROM rentals WHERE MONTH(rental_date) = $month_num AND YEAR(rental_date) = YEAR(CURRENT_DATE)")->fetchColumn();
    
    // Revenue
    $revenue = $pdo->query("SELECT SUM(amount) FROM payments WHERE payment_status = 'paid' AND MONTH(payment_date) = $month_num AND YEAR(payment_date) = YEAR(CURRENT_DATE)")->fetchColumn() ?: 0;
    
    // Top Vehicle
    $top_vehicle_stmt = $pdo->query("
        SELECT v.vehicle_name 
        FROM rentals r 
        JOIN vehicles v ON r.vehicle_id = v.id 
        WHERE MONTH(r.rental_date) = $month_num 
        GROUP BY r.vehicle_id 
        ORDER BY COUNT(*) DESC LIMIT 1
    ");
    $top_vehicle = $top_vehicle_stmt->fetchColumn() ?: '-';
    
    fputcsv($output, [$month, $rentals, $revenue, $top_vehicle]);
}

fclose($output);
exit();
