<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 0); // Stäng av HTML-felmeddelanden
header('Content-Type: application/json');

require_once 'config.php';
require_once 'auth.php';
if (isset($_POST['username']) && isset($_POST['password'])) {
    if (login($_POST['username'], $_POST['password'])) {
        echo json_encode([
            'success' => true,
            'role' => $_SESSION['role'],
            'redirect' => $_SESSION['role'] === 'teacher' ? 'teacher.html' : 'index.html'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Fel användarnamn eller lösenord'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Missing username or password'
    ]);
}
?>