<?php
session_start();
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Please log in.');
}

if (!function_exists('escape')) {
    function escape($value) {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

$filters = [
    'all'      => 'All',
    'sales'    => 'Sales Leads',
    'support'  => 'Support',
    'assigned' => 'Assigned to me',
];

// Only accept a known filter; anything else falls back to "all"
$filter = $_GET['filter'] ?? 'all';
if (!is_string($filter) || !isset($filters[$filter])) {
    $filter = 'all';
}

$sql = "SELECT id, title, firstname, lastname, email, company, type FROM Contacts";
$params = [];

if ($filter === 'sales') {
    $sql .= " WHERE type = ?";
    $params[] = 'Sales Lead';
} elseif ($filter === 'support') {
    $sql .= " WHERE type = ?";
    $params[] = 'Support';
} elseif ($filter === 'assigned') {
    $sql .= " WHERE assigned_to = ?";
    $params[] = $_SESSION['user_id'];
}

$sql .= " ORDER BY created_at DESC, id DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Unable to load contacts.');
}
?>
<link rel="stylesheet" href="css/dashboard.css">

<div class="dashboard">

    <div class="page-header">
        <h1>Dashboard</h1>
        <a href="new_contact.php" class="btn load">+ Add Contact</a>
    </div>

    <div class="card">

        <nav class="dashboard-filters" aria-label="Filter contacts">
            <strong>Filter By:</strong>
            <?php foreach ($filters as $key => $label): ?>
                <a href="dashboard.php?filter=<?= $key ?>"
                   class="load<?= $key === $filter ? ' active' : '' ?>"
                   <?= $key === $filter ? 'aria-current="true"' : '' ?>><?= escape($label) ?></a>
            <?php endforeach; ?>
        </nav>

        <table class="contacts-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Company</th>
                    <th>Type</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacts as $contact): ?>
                    <?php
                        $detailsUrl = 'contact_details.php?id=' . (int) $contact['id'];
                        $badgeClass = $contact['type'] === 'Sales Lead' ? 'sales-lead' : 'support';
                    ?>
                    <tr>
                        <td class="contact-name">
                            <a href="<?= $detailsUrl ?>" class="load">
                                <?= escape(trim($contact['title'] . ' ' . $contact['firstname'] . ' ' . $contact['lastname'])) ?>
                            </a>
                        </td>
                        <td><?= escape($contact['email']) ?></td>
                        <td><?= escape($contact['company']) ?></td>
                        <td><span class="badge <?= $badgeClass ?>"><?= escape($contact['type']) ?></span></td>
                        <td><a href="<?= $detailsUrl ?>" class="load">View</a></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($contacts)): ?>
                    <tr>
                        <td colspan="5" class="empty">No contacts found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>
