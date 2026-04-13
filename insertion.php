<?php
require_once 'dbconfig.php';

// Inserting a new dish. Named placeholders again so that we handle security.
$sql = "INSERT INTO MenuItems (name, description, price, category) 
        VALUES (:name, :desc, :price, :cat)";
$stmt = $pdo->prepare($sql);

$isInserted = $stmt->execute([
    'name' => 'Kambing Rice',
    'desc' => 'Fried rice mixed with bits of goat meat and soy sauce',
    'price' => 150.00,
    'cat' => 'Main Course'
]);

// Simple validation to check if it actually went through
if ($isInserted) {
    echo "Inserted Kambing Rice to the DB successfully!";
}
?>