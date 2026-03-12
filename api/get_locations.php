<?php
// api/get_locations.php - Admin dashboard polls this for live updates
header('Content-Type: application/json');

require_once '../includes/db.php';
require_once '../includes/auth.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$conn  = db();
$admin = getCurrentAdmin();

// Get all active sessions for this admin with latest location
$sql = "
    SELECT 
        ts.id,
        ts.session_token,
        ts.label,
        ts.created_at,
        ts.last_seen,
        ts.is_active,
        ll.latitude,
        ll.longitude,
        ll.accuracy,
        ll.speed,
        ll.heading,
        ll.recorded_at,
        ll.device_info
    FROM tracking_sessions ts
    LEFT JOIN location_logs ll ON ll.id = (
        SELECT id FROM location_logs 
        WHERE session_token = ts.session_token 
        ORDER BY recorded_at DESC LIMIT 1
    )
    WHERE ts.admin_id = ?
    ORDER BY ts.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $admin['id']);
$stmt->execute();
$result = $stmt->get_result();

$sessions = [];
while ($row = $result->fetch_assoc()) {
    $sessions[] = $row;
}
$stmt->close();

echo json_encode(['success' => true, 'sessions' => $sessions]);
?>
