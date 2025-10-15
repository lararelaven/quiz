<?php
require_once 'config.php';
require_once 'auth.php';

function submit_mission($mission_id, $content, $file_path = null) {
    global $conn;
    
    if (!is_logged_in()) {
        return ['success' => false, 'message' => 'Not logged in'];
    }
    
    $group_id = $_SESSION['group_id'];
    
    $stmt = $conn->prepare("INSERT INTO submissions (mission_id, group_id, content, file_path) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $mission_id, $group_id, $content, $file_path);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Submission received'];
    } else {
        return ['success' => false, 'message' => 'Error submitting mission'];
    }
}

function review_submission($submission_id, $status, $feedback = '') {
    global $conn;
    
    if (!is_teacher()) {
        return ['success' => false, 'message' => 'Unauthorized'];
    }
    
    $stmt = $conn->prepare("UPDATE submissions SET status = ?, feedback = ? WHERE id = ?");
    $stmt->bind_param("ssi", $status, $feedback, $submission_id);
    
    if ($stmt->execute()) {
        if ($status === 'approved') {
            // Get mission XP and update group total
            $mission_query = $conn->prepare("
                SELECT s.group_id, m.xp 
                FROM submissions s
                JOIN missions m ON s.mission_id = m.id
                WHERE s.id = ?
            ");
            $mission_query->bind_param("i", $submission_id);
            $mission_query->execute();
            $result = $mission_query->get_result()->fetch_assoc();
            
            // Update group XP
            $update_xp = $conn->prepare("
                UPDATE groups 
                SET total_xp = total_xp + ? 
                WHERE id = ?
            ");
            $update_xp->bind_param("ii", $result['xp'], $result['group_id']);
            $update_xp->execute();
        }
        return ['success' => true, 'message' => 'Review submitted'];
    } else {
        return ['success' => false, 'message' => 'Error updating submission'];
    }
}

function get_group_submissions($group_id) {
    global $conn;
    
    $stmt = $conn->prepare("
        SELECT s.*, m.title as mission_title
        FROM submissions s
        JOIN missions m ON s.mission_id = m.id
        WHERE s.group_id = ?
        ORDER BY s.submitted_at DESC
    ");
    $stmt->bind_param("i", $group_id);
    $stmt->execute();
    
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function get_pending_submissions() {
    global $conn;
    
    if (!is_teacher()) {
        return [];
    }
    
    $result = $conn->query("
        SELECT s.*, g.name as group_name, m.title as mission_title
        FROM submissions s
        JOIN groups g ON s.group_id = g.id
        JOIN missions m ON s.mission_id = m.id
        WHERE s.status = 'pending'
        ORDER BY s.submitted_at ASC
    ");
    
    return $result->fetch_all(MYSQLI_ASSOC);
}
?>