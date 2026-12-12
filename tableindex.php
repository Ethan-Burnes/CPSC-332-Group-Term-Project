// Logan Ibasitas | Ethan Burnes | Hai Duong-To

<?php
require_once __DIR__ . '/config.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function displayTable($rows, $columns) {
    if (!$rows) {
        echo '<p>No matching records found.</p>';
        return;
    }
    echo '<div class="table-wrap"><table><thead><tr>';
    foreach ($columns as $label) {
        echo '<th>' . e($label) . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($row as $value) {
            echo '<td>' . e($value) . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}

$action = $_GET['action'] ?? '';
$results = null;
$error = '';
$columns = [];
$title = '';