// Logan Ibasitas | Ethan Burnes | Hai-Duong To

<?php
$host = 'mariadb';
$dbname = 'cs332f??';
$username = 'cs332f??';
$password = 'YOUR_ASSIGNED_PASSWORD';

$pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);