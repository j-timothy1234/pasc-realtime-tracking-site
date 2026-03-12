<?php
// api/manage_session.php - Create / delete / toggle tracking sessions
header('Content-Type: application/json');

require_once '../includes/db.php';
require_once '../includes/auth.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$input  = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_POST;

$action = isset($input['action']) ? $input['action'] : (isset($_GET['action']) ? $_GET['action'] : '');
$conn   = db();
$admin  = getCurrentAdmin();

switch ($action) {

    case 'create':
        $label = isset($input['label']) ? sanitize(substr($input['label'], 0, 150)) : 'Device ' . date('d M H:i');
        $token = generateToken(32);

        $stmt = $conn->prepare("INSERT INTO tracking_sessions (session_token, label, admin_id) VALUES (?, ?, ?)");
        $stmt->bind_param('ssi', $token, $label, $admin['id']);
        if ($stmt->execute()) {
            $id = $conn->insert_id;
            // NOTE: link is built client-side from window.location so it always uses the correct IP
            echo json_encode(['success' => true, 'token' => $token, 'id' => $id, 'label' => $label]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to create session']);
        }
        $stmt->close();
        break;

    case 'delete':
        $token = isset($input['token']) ? sanitize($input['token']) : '';
        if (empty($token)) { echo json_encode(['success' => false, 'error' => 'Token required']); exit; }

        $stmt = $conn->prepare("DELETE FROM tracking_sessions WHERE session_token = ? AND admin_id = ?");
        $stmt->bind_param('si', $token, $admin['id']);
        $stmt->execute();

        // Also delete logs
        $stmt2 = $conn->prepare("DELETE FROM location_logs WHERE session_token = ?");
        $stmt2->bind_param('s', $token);
        $stmt2->execute();
        $stmt2->close();

        echo json_encode(['success' => true]);
        $stmt->close();
        break;

    case 'toggle':
        $token  = isset($input['token'])  ? sanitize($input['token']) : '';
        $active = isset($input['active']) ? intval($input['active'])  : 0;
        if (empty($token)) { echo json_encode(['success' => false, 'error' => 'Token required']); exit; }

        $stmt = $conn->prepare("UPDATE tracking_sessions SET is_active = ? WHERE session_token = ? AND admin_id = ?");
        $stmt->bind_param('isi', $active, $token, $admin['id']);
        $stmt->execute();

        echo json_encode(['success' => true]);
        $stmt->close();
        break;

    default:
        echo json_encode(['success' => false, 'error' => 'Unknown action']);
}
?>