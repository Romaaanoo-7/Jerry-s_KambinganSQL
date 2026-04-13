<?php
require_once 'dbconfig.php';

// Deleting a specific item. Using the ID is safer, but name works for this demo.
$sql = "DELETE FROM MenuItems WHERE name = ?";
$stmt = $pdo->prepare($sql);

// Removing the item I just added so I don't clutter the table during testing
$isDeleted = $stmt->execute(['Kambing Rice']);

if ($isDeleted) {
    echo "Record wiped out successfully!";
}
?>