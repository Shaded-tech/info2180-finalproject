<?php
session_start();
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

// Only admins may add users
if (($_SESSION['role'] ?? '') !== 'Admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'errors' => ['Admin access required.']]);
    exit;
}

$firstname = trim($_POST['firstname'] ?? '');
$lastname  = trim($_POST['lastname'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';
$role      = $_POST['role'] ?? '';

$errors = [];
if ($firstname === '') $errors[] = 'First name is required.';
if ($lastname === '')  $errors[] = 'Last name is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
if (!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/', $password)) {
    $errors[] = 'Password needs 8+ characters with a number, a lowercase and a capital letter.';
}
if (!in_array($role, ['Admin', 'Member'], true)) $errors[] = 'Role must be Admin or Member.';

// Email already used?
if (!$errors) {
    $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $check->execute([$email]);
    if ($check->fetch()) $errors[] = 'That email is already registered.';
}

if ($errors) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

$stmt = $pdo->prepare(
    'INSERT INTO users (firstname, lastname, password, email, role, created_at)
     VALUES (?, ?, ?, ?, ?, NOW())'
);
$stmt->execute([
    $firstname,
    $lastname,
    password_hash($password, PASSWORD_DEFAULT),
    $email,
    $role,
]);

echo json_encode(['success' => true, 'message' => 'User added successfully.']);