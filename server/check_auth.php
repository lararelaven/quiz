<?php
session_start();
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

echo json_encode([
    'authenticated' => is_logged_in(),
    'role' => $_SESSION['role'] ?? null,
    'group_id' => $_SESSION['group_id'] ?? null
]);
?>