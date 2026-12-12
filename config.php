<?php
// Logan Ibasitas | Ethan Burnes | Hai Duong-To

$dbHost = 'localhost';
$dbName = 'university_project';
$dbUser = 'YOUR_MYSQL_USERNAME';
$dbPass = 'YOUR_MYSQL_PASSWORD';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Check config.php and server permissions.');
}
