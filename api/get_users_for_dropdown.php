<?php
session_start();
require_once __DIR__ . '/../db.php';

// TEMPORARY: remove once Person 1's login works
//$_SESSION['user_id'] = 1;

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'errors' => ['Not logged in.']]);
    exit;
}

$stmt = $pdo->query("SELECT id, firstname, lastname FROM users ORDER BY firstname, lastname");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));