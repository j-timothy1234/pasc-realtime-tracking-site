<?php
// api/auth.php
header('Content-Type: application/json');

require_once '../includes/db.php';
require_once '../includes/auth.php';

$input  = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_POST;

$action = isset($input['action']) ? $input['action'] : '';
$conn   = db();

switch ($action) {

    case 'register':
        $username  = sanitize($input['username']  ?? '');
        $email     = sanitize($input['email']     ?? '');
        $full_name = sanitize($input['full_name'] ?? '');
        $password  = $input['password']           ?? '';
        $confirm   = $input['confirm']            ?? '';

        if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
            echo json_encode(['success' => false, 'error' => 'All fields are required']); exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'error' => 'Invalid email address']); exit;
        }
        if (strlen($password) < 8) {
            echo json_encode(['success' => false, 'error' => 'Password must be at least 8 characters']); exit;
        }
        if ($password !== $confirm) {
            echo json_encode(['success' => false, 'error' => 'Passwords do not match']); exit;
        }

        // Check duplicate
        $stmt = $conn->prepare("SELECT id FROM admins WHERE username = ? OR email = ?");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            echo json_encode(['success' => false, 'error' => 'Username or email already exists']); exit;
        }
        $stmt->close();

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO admins (username, email, password, full_name) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss', $username, $email, $hash, $full_name);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Account created successfully']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Registration failed']);
        }
        $stmt->close();
        break;

    case 'login':
        $username = sanitize($input['username'] ?? '');
        $password = $input['password']          ?? '';

        if (empty($username) || empty($password)) {
            echo json_encode(['success' => false, 'error' => 'Username and password required']); exit;
        }

        $stmt = $conn->prepare("SELECT id, username, full_name, password FROM admins WHERE username = ? OR email = ?");
        $stmt->bind_param('ss', $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            echo json_encode(['success' => false, 'error' => 'Invalid credentials']); exit;
        }

        $admin = $result->fetch_assoc();
        $stmt->close();

        if (!password_verify($password, $admin['password'])) {
            echo json_encode(['success' => false, 'error' => 'Invalid credentials']); exit;
        }

        loginAdmin($admin);
        echo json_encode(['success' => true, 'message' => 'Login successful', 'name' => $admin['full_name']]);
        break;

    case 'logout':
        logoutAdmin();
        echo json_encode(['success' => true]);
        break;

    case 'check':
        echo json_encode(['logged_in' => isLoggedIn()]);
        break;

    default:
        echo json_encode(['success' => false, 'error' => 'Unknown action']);
}
?>
