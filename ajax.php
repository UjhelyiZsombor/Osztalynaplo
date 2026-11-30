<?php
session_start();

$classes = $_SESSION['classes'] ?? [];
$selectedClass = $_GET['class'] ?? '';

header('Content-Type: application/json');

if ($selectedClass === 'all') {
    $result = [];
    foreach ($classes as $students) {
        $result = array_merge($result, $students);
    }
    echo json_encode($result);
} else {
    echo json_encode($classes[$selectedClass] ?? []);
}