<?php
require_once 'dbconfig.php';

// Joining Orders, Customers, and Employees. 
// Included Aliases(AS) here because multiple tables have a 'name' column.
$sql = "SELECT 
            Orders.order_id, 
            Customers.name AS customer_name, 
            Employees.name AS processed_by, 
            Orders.total_amount 
        FROM Orders
        JOIN Customers ON Orders.customer_id = Customers.customer_id
        JOIN Employees ON Orders.employee_id = Employees.employee_id";

$stmt = $pdo->query($sql);
$joinedData = $stmt->fetchAll();

echo "<pre>";
print_r($joinedData);
echo "</pre>";
?>