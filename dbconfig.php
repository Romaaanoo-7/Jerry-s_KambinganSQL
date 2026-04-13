<?php
// dbconfig.php
$host = 'localhost';
$dbname = 'jerrys_kambingan';
$username = 'root'; // default for xampp
$password = '';     // leaving this blank since local db has no pass

try {
    // Setup DSN. Added charset so weird characters don't break the UI
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);

    // Setting to exception mode so errors actually show up instead of silently failing
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Forcing associative arrays by default so I don't have to type it on every fetch
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Catch block just in case MySQL isn't running in XAMPP
    die("DB Connection failed: " . $e->getMessage());
}
?>