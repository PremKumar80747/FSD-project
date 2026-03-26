<?php
require_once '../config/db.php';

$pdo = getDBConnection();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'register') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student'; // restrict this in prod, but fine for project

    if (empty($name) || empty($email) || empty($password)) {
        jsonResponse(false, 'All fields are required.');
    }

    // Check if email exists
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        jsonResponse(false, 'Email already registered.');
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
    if ($stmt->execute([$name, $email, $hashed_password, $role])) {
        jsonResponse(true, 'Registration successful. You can now login.');
    } else {
        jsonResponse(false, 'Registration failed.');
    }
}
elseif ($action === 'login') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        jsonResponse(false, 'Email and password are required.');
    }

    $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        jsonResponse(true, 'Login successful.', [
            'id' => $user['id'],
            'name' => $user['name'],
            'role' => $user['role']
        ]);
    } else {
        jsonResponse(false, 'Invalid email or password.');
    }
}
elseif ($action === 'logout') {
    session_destroy();
    jsonResponse(true, 'Logged out successfully.');
}
elseif ($action === 'check') {
    if (isset($_SESSION['user_id'])) {
        jsonResponse(true, 'Authenticated', [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['name'],
            'role' => $_SESSION['role']
        ]);
    } else {
        jsonResponse(false, 'Not authenticated');
    }
}
else {
    jsonResponse(false, 'Invalid action.');
}
?>
