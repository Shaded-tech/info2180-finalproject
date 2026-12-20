<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  echo json_encode(['error' => 'You must be logged in to view contacts.']);
  exit;
}

require_once __DIR__ . '/../config/db.php'; // expected to expose a PDO connection as $pdo

$filter = $_GET['filter'] ?? 'all';
if (!in_array($filter, ['all', 'sales', 'support', 'assigned'], true)) {
  $filter = 'all';
}

$sql = "SELECT id, title, firstname, lastname, email, company, type FROM Contacts";
$params = [];

switch ($filter) {
  case 'sales':
    $sql .= " WHERE type = :type";
    $params[':type'] = 'Sales Lead';
    break;
  case 'support':
    $sql .= " WHERE type = :type";
    $params[':type'] = 'Support';
    break;
  case 'assigned':
    $sql .= " WHERE assigned_to = :uid";
    $params[':uid'] = (int) $_SESSION['user_id'];
    break;
}

$sql .= " ORDER BY created_at DESC";

try {
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  echo json_encode(['filter' => $filter, 'contacts' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} 
catch (PDOException $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Could not load contacts. Please try again.']);
}
