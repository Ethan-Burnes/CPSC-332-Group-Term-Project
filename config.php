<?php

// Logan Ibasitas | Ethan Burnes | Hai-Duong To

$host = 'mariadb';
$dbname = 'cs332f17';
$username = 'cs332f17';
$password = 'YOUR_ASSIGNED_PASSWORD';

$pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password
);

$pdo->setAttribute(
    PDO::ATTR_DEFAULT_FETCH_MODE,
    PDO::FETCH_ASSOC
);

$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);
