<?php
session_start();
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'errors' => ['Method not allowed.']]);
    exit;
}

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
if ($firstname === '') {
    $errors[] = 'First name is required.';
} elseif (strlen($firstname) > 50) {
    $errors[] = 'First name must be 50 characters or fewer.';
}

if ($lastname === '') {
    $errors[] = 'Last name is required.';
} elseif (strlen($lastname) > 50) {
    $errors[] = 'Last name must be 50 characters or fewer.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    $errors[] = 'Enter a valid email address.';
}

if (!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/', $password)) {
    $errors[] = 'Password needs 8+ characters with a number, a lowercase and a capital letter.';
}

if (!in_array($role, ['Admin', 'Member'], true)) {
    $errors[] = 'Role must be Admin or Member.';
}

try {
    // Email already used?
    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM Users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'That email is already registered.';
        }
    }

    if ($errors) {
        http_response_code(400);
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO Users (firstname, lastname, password, email, Role, created_at)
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
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'errors' => ['Unable to add user.']]);
}
