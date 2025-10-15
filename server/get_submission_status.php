<?php
session_start();
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

if (!isset($_GET['mission_id'])) {
    echo json_encode(['error' => 'Missing mission ID']);
    exit;
}

$mission_id = $_GET['mission_id'];
$group_id = $_SESSION['group_id'];

$stmt = $conn->prepare("
    SELECT id, status, feedback, submitted_at 
    FROM submissions 
    WHERE mission_id = ? AND group_id = ? 
    ORDER BY submitted_at DESC 
    LIMIT 1
");

$stmt->bind_param("si", $mission_id, $group_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $submission = $result->fetch_assoc();
    echo json_encode(['success' => true, 'submission' => $submission]);
} else {
    echo json_encode(['success' => true, 'submission' => null]);
}
?>