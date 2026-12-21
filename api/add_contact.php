<?php
session_start();
require_once __DIR__ . '/../db.php';

// TEMPORARY: remove once Person 1's login works
//$_SESSION['user_id'] = 1;

header('Content-Type: application/json');

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'errors' => ['Not logged in.']]);
    exit;
}

// Must be a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'errors' => ['Invalid request method.']]);
    exit;
}

// Read and trim input
$title       = trim($_POST['title'] ?? '');
$firstname   = trim($_POST['firstname'] ?? '');
$lastname    = trim($_POST['lastname'] ?? '');
$email       = trim($_POST['email'] ?? '');
$telephone   = trim($_POST['telephone'] ?? '');
$company     = trim(strip_tags($_POST['company'] ?? ''));
$type        = trim($_POST['type'] ?? '');
$assigned_to = trim($_POST['assigned_to'] ?? '');

$errors = [];

// Whitelisted values
$allowedTitles = ['Mr', 'Mrs', 'Ms', 'Dr', 'Prof'];
$allowedTypes  = ['Sales Lead', 'Support'];

if (!in_array($title, $allowedTitles, true)) {
    $errors[] = 'Please select a valid title.';
}

// Names: letters, spaces, hyphens, apostrophes
$namePattern = "/^[\p{L}][\p{L} '\-]{0,99}$/u";
if (!preg_match($namePattern, $firstname)) {
    $errors[] = 'First name is required and may only contain letters, spaces, hyphens and apostrophes.';
}
if (!preg_match($namePattern, $lastname)) {
    $errors[] = 'Last name is required and may only contain letters, spaces, hyphens and apostrophes.';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
    $errors[] = 'Please enter a valid email address.';
}

if (!preg_match('/^[0-9+()\-\s]{7,20}$/', $telephone)) {
    $errors[] = 'Please enter a valid telephone number (7 to 20 digits, may include + ( ) - and spaces).';
}

if ($company === '' || strlen($company) > 255) {
    $errors[] = 'Company is required (max 255 characters).';
}

if (!in_array($type, $allowedTypes, true)) {
    $errors[] = 'Please select a valid contact type.';
}

// Assigned user must be a real user
if (!ctype_digit($assigned_to)) {
    $errors[] = 'Please select a user to assign this contact to.';
} else {
    $check = $pdo->prepare("SELECT id FROM users WHERE id = ?");
    $check->execute([(int)$assigned_to]);
    if (!$check->fetch()) {
        $errors[] = 'The selected user does not exist.';
    }
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

// Insert
try {
    $stmt = $pdo->prepare(
        "INSERT INTO contacts
            (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())"
    );
    $stmt->execute([
        $title, $firstname, $lastname, $email, $telephone,
        $company, $type, (int)$assigned_to, (int)$_SESSION['user_id']
    ]);

    echo json_encode(['success' => true, 'message' => 'Contact added successfully.']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'errors' => ['Something went wrong saving the contact.']]);
}