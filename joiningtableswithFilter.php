<?php
require_once 'dbconfig.php';

// Same join as before, but added a WHERE clause at the end.
$sql = "SELECT 
            Orders.order_id, 
            Customers.name AS customer_name, 
            Employees.name AS cashier_name, 
            Orders.status 
        FROM Orders
        JOIN Customers ON Orders.customer_id = Customers.customer_id
        JOIN Employees ON Orders.employee_id = Employees.employee_id
        WHERE Orders.status = :status"; // Using named parameters for cleaner binding

$stmt = $pdo->prepare($sql);
// Passing 'Pending' to the status parameter
$stmt->execute(['status' => 'Pending']);
$pendingOrders = $stmt->fetchAll();

echo "<pre>";
print_r($pendingOrders);
echo "</pre>";
?>