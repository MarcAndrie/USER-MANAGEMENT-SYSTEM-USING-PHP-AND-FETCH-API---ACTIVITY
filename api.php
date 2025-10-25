<?php
// api.php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';

$pdo = getPDO();

// Read action from POST or GET
$action = $_REQUEST['action'] ?? '';

$response = ['success' => false];

function bad($msg) {
    echo json_encode(['success' => false, 'message' => $msg]);
    exit;
}

switch ($action) {
    case 'register':
        // expect: username, firstname, lastname, password, confirm_password, is_admin (optional)
        $username = trim($_POST['username'] ?? '');
        $firstname = trim($_POST['firstname'] ?? '');
        $lastname = trim($_POST['lastname'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $is_admin = isset($_POST['is_admin']) && ($_POST['is_admin'] == '1' || $_POST['is_admin'] === 'true') ? 1 : 0;

        if ($username === '' || $firstname === '' || $lastname === '' || $password === '' || $confirm === '') {
            bad('All fields are required.');
        }
        if (strlen($password) < 8) {
            bad('Password must be at least 8 characters.');
        }
        if ($password !== $confirm) {
            bad('Password and confirm password do not match.');
        }
        // check username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            bad('Username is already taken.');
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, is_admin, password) VALUES (?, ?, ?, ?, ?)");
        try {
            $stmt->execute([$username, $firstname, $lastname, $is_admin, $hash]);
            echo json_encode(['success' => true, 'message' => 'Registration successful. You can now log in.']);
        } catch (Exception $e) {
            bad('Could not create user.');
        }
        break;

    case 'login':
        // expect: username, password
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            bad('Username and password are required.');
        }

        $stmt = $pdo->prepare("SELECT id, username, firstname, lastname, is_admin, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if (!$user) bad('Invalid username or password.');

        if (!password_verify($password, $user['password'])) {
            bad('Invalid username or password.');
        }

        // set session
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['firstname'] = $user['firstname'];
        $_SESSION['lastname'] = $user['lastname'];
        $_SESSION['is_admin'] = (bool)$user['is_admin'];

        echo json_encode(['success' => true, 'message' => 'Login successful.']);
        break;

    case 'logout':
        session_unset();
        session_destroy();
        echo json_encode(['success' => true, 'message' => 'Logged out.']);
        break;

    case 'check_username':
        // GET or POST param: username
        $username = trim($_REQUEST['username'] ?? '');
        if ($username === '') bad('Username required.');
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $exists = (bool)$stmt->fetch();
        echo json_encode(['success' => true, 'exists' => $exists]);
        break;

    case 'get_users':
        // return all users (admin only)
        if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
            http_response_code(403);
            bad('Unauthorized.');
        }
        $stmt = $pdo->query("SELECT id, username, firstname, lastname, is_admin, date_added FROM users ORDER BY date_added DESC");
        $users = $stmt->fetchAll();
        echo json_encode(['success' => true, 'users' => $users]);
        break;

    case 'add_user':
        // admin-only add user (from modal)
        if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
            http_response_code(403);
            bad('Unauthorized.');
        }
        $username = trim($_POST['username'] ?? '');
        $firstname = trim($_POST['firstname'] ?? '');
        $lastname = trim($_POST['lastname'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $is_admin = isset($_POST['is_admin']) && ($_POST['is_admin'] == '1' || $_POST['is_admin'] === 'true') ? 1 : 0;

        if ($username === '' || $firstname === '' || $lastname === '' || $password === '' || $confirm === '') {
            bad('All fields are required.');
        }
        if (strlen($password) < 8) {
            bad('Password must be at least 8 characters.');
        }
        if ($password !== $confirm) {
            bad('Password and confirm password do not match.');
        }
        // check username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            bad('Username is already taken.');
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, is_admin, password) VALUES (?, ?, ?, ?, ?)");
        try {
            $stmt->execute([$username, $firstname, $lastname, $is_admin, $hash]);
            echo json_encode(['success' => true, 'message' => 'User added.']);
        } catch (Exception $e) {
            bad('Could not add user.');
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
        break;
}