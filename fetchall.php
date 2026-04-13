<?php
require_once 'dbconfig.php';

// Pulling every data from MenuItems. 
$stmt = $pdo->prepare("SELECT * FROM MenuItems");
$stmt->execute();

// fetchAll is easier here since we want the entire table data at once
$menuItems = $stmt->fetchAll();

// Wrapped in pre tags so the array structure doesn't look like a mess on the browser
echo "<pre>";
print_r($menuItems);
echo "</pre>";
?>