<?php
require_once 'dbconfig.php';

// Grabbing all drinks to render them on the UI
$stmt = $pdo->query("SELECT * FROM MenuItems WHERE category = 'Beverage'");
$drinks = $stmt->fetchAll();
?>

<table border="1" cellpadding="8" style="border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>ID</th>
            <th>Beverage Name</th>
            <th>Description</th>
            <th>Price (PHP)</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($drinks as $drink): // Standard foreach loop over the assoc array ?>
            <tr>
                <td>
                    <?php echo htmlspecialchars($drink['item_id']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($drink['name']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($drink['description']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($drink['price']); ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>