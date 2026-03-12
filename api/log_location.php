<?php
// api/log_location.php - Called by tracked device to push GPS coords
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_POST;

$token    = isset($input['token'])    ? sanitize($input['token'])    : '';
$lat      = isset($input['lat'])      ? floatval($input['lat'])      : null;
$lng      = isset($input['lng'])      ? floatval($input['lng'])      : null;
$accuracy = isset($input['accuracy']) ? floatval($input['accuracy']) : null;
$altitude = isset($input['altitude']) ? floatval($input['altitude']) : null;
$speed    = isset($input['speed'])    ? floatval($input['speed'])    : null;
$heading  = isset($input['heading'])  ? floatval($input['heading'])  : null;
$device   = isset($input['device'])   ? sanitize(substr($input['device'], 0, 500)) : null;

if (empty($token) || $lat === null || $lng === null) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit;
}

$conn = db();

// Verify token exists and is active
$stmt = $conn->prepare("SELECT id FROM tracking_sessions WHERE session_token = ? AND is_active = 1");
$stmt->bind_param('s', $token);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid or inactive tracking token']);
    exit;
}
$stmt->close();

// Insert location log
$stmt = $conn->prepare("INSERT INTO location_logs (session_token, latitude, longitude, accuracy, altitude, speed, heading, device_info) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param('sdddddds', $token, $lat, $lng, $accuracy, $altitude, $speed, $heading, $device);
$stmt->execute();
$stmt->close();

// Update last_seen on session
$stmt = $conn->prepare("UPDATE tracking_sessions SET last_seen = NOW() WHERE session_token = ?");
$stmt->bind_param('s', $token);
$stmt->execute();
$stmt->close();

echo json_encode(['success' => true, 'message' => 'Location recorded']);
?>
