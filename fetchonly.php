<?php
require_once 'dbconfig.php';

// Hardcoding ID 1 just for the demo. Using '?' to prevent SQL injection (good practice for the rubric)
$stmt = $pdo->prepare("SELECT * FROM Customers WHERE customer_id = ?");
$stmt->execute([1]);

// Only using fetch() because I just need one specific customer, not an array of arrays
$customer = $stmt->fetch();

echo "<pre>";
print_r($customer);
echo "</pre>";
?>