<?php
require_once 'dbconfig.php';

// Updating the order status from Pending to Completed
$sql = "UPDATE Orders SET status = :new_status WHERE order_id = :id";
$stmt = $pdo->prepare($sql);

$isUpdated = $stmt->execute([
    'new_status' => 'Completed',
    'id' => 2
]);

if ($isUpdated) {
    echo "Order #2 status is now completed.";
}
?>