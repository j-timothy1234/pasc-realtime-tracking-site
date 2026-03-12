<?php
// api/get_history.php - Returns full path/trail for a session
header('Content-Type: application/json');

require_once '../includes/db.php';
require_once '../includes/auth.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$token = isset($_GET['token']) ? sanitize($_GET['token']) : '';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 200;

if (empty($token)) {
    echo json_encode(['success' => false, 'error' => 'Token required']);
    exit;
}

$conn  = db();
$admin = getCurrentAdmin();

// Verify session belongs to this admin
$stmt = $conn->prepare("SELECT id FROM tracking_sessions WHERE session_token = ? AND admin_id = ?");
$stmt->bind_param('si', $token, $admin['id']);
$stmt->execute();
if ($stmt->get_result()->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Session not found']);
    exit;
}
$stmt->close();

// Get location history
$stmt = $conn->prepare("SELECT latitude, longitude, accuracy, speed, heading, recorded_at FROM location_logs WHERE session_token = ? ORDER BY recorded_at ASC LIMIT ?");
$stmt->bind_param('si', $token, $limit);
$stmt->execute();
$result = $stmt->get_result();

$history = [];
while ($row = $result->fetch_assoc()) {
    $history[] = $row;
}
$stmt->close();

echo json_encode(['success' => true, 'history' => $history]);
?>
