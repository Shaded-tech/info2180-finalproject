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

try {
    $stmt = $pdo->query(
        'SELECT id, firstname, lastname, email, Role AS role, created_at
         FROM Users
         ORDER BY created_at DESC'
    );

    echo json_encode(['success' => true, 'users' => $stmt->fetchAll()]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'errors' => ['Unable to load users.']]);
}
