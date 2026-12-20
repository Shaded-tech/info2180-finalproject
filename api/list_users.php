<?php
session_start();
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

// Only admins may view the user list
if (($_SESSION['role'] ?? '') !== 'Admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'errors' => ['Admin access required.']]);
    exit;
}

$stmt = $pdo->query(
    'SELECT id, firstname, lastname, email, role, created_at
     FROM users
     ORDER BY created_at DESC'
);

echo json_encode(['success' => true, 'users' => $stmt->fetchAll()]);