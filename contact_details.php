<?php
session_start();
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Please log in.');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$userId = $_SESSION['user_id'];

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid contact ID.');
}

if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}

function escape($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Get contact information
$stmt = $pdo->prepare("
    SELECT Contacts.*,
    CONCAT(creator.firstname, ' ', creator.lastname) AS creator_name,
    CONCAT(assigned.firstname, ' ', assigned.lastname) AS assigned_name
    FROM Contacts
    LEFT JOIN Users creator ON Contacts.created_by = creator.id
    LEFT JOIN Users assigned ON Contacts.assigned_to = assigned.id
    WHERE Contacts.id = ?
");

$stmt->execute([$id]);
$contact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    http_response_code(404);
    exit('Contact not found.');
}

// Handle contact actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['contact_csrf'], $token)) {
        http_response_code(403);
        exit('Invalid request.');
    }

    $action = $_POST['action'] ?? '';

    try {

        // Assign contact to current user
        if ($action === 'assign') {
            $stmt = $pdo->prepare("
                UPDATE Contacts
                SET assigned_to = ?, updated_at = NOW()
                WHERE id = ?
            ");

            $stmt->execute([$userId, $id]);
        }

        // Switch contact type
        elseif ($action === 'switch') {
            $stmt = $pdo->prepare("
                UPDATE Contacts
                SET type = CASE
                    WHEN type = 'Support' THEN 'Sales Lead'
                    ELSE 'Support'
                END,
                updated_at = NOW()
                WHERE id = ?
            ");

            $stmt->execute([$id]);
        }

        // Add a note
        elseif ($action === 'note') {

            $comment = $_POST['comment'] ?? '';
            $comment = is_string($comment) ? trim($comment) : '';

            if ($comment === '' || strlen($comment) > 5000) {
                http_response_code(400);
                exit('Enter a valid note.');
            }

            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                INSERT INTO Notes
                (contact_id, comment, created_by, created_at)
                VALUES (?, ?, ?, NOW())
            ");

            $stmt->execute([$id, $comment, $userId]);

            $stmt = $pdo->prepare("
                UPDATE Contacts
                SET updated_at = NOW()
                WHERE id = ?
            ");

            $stmt->execute([$id]);

            $pdo->commit();
        }

        else {
            http_response_code(400);
            exit('Invalid action.');
        }

        header("Location: contact_details.php?id=$id", true, 303);
        exit;

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        http_response_code(500);
        exit('Unable to update contact.');
    }
}

// Get contact notes
$notesStmt = $pdo->prepare("
    SELECT Notes.*,
    CONCAT(Users.firstname, ' ', Users.lastname) AS author
    FROM Notes
    LEFT JOIN Users ON Notes.created_by = Users.id
    WHERE Notes.contact_id = ?
    ORDER BY Notes.created_at DESC
");

$notesStmt->execute([$id]);
$notes = $notesStmt->fetchAll(PDO::FETCH_ASSOC);

$csrf = escape($_SESSION['contact_csrf']);
?>

<div class="contact-details">

    <h1>
        <?= escape($contact['title']) ?>
        <?= escape($contact['firstname']) ?>
        <?= escape($contact['lastname']) ?>
    </h1>

    <div class="contact-actions">

        <form method="POST"
              action="contact_details.php?id=<?= $id ?>"
              data-contact-form>

            <input type="hidden" name="csrf" value="<?= $csrf ?>">
            <input type="hidden" name="action" value="assign">

            <button type="submit">Assign to me</button>
        </form>

        <form method="POST"
              action="contact_details.php?id=<?= $id ?>"
              data-contact-form>

            <input type="hidden" name="csrf" value="<?= $csrf ?>">
            <input type="hidden" name="action" value="switch">

            <button type="submit">
                Switch to
                <?= $contact['type'] === 'Support'
                    ? 'Sales Lead' : 'Support' ?>
            </button>

        </form>

    </div>

    <p id="contact-error" class="error" hidden></p>

    <section class="contact-information">

        <h2>Contact Information</h2>

        <p><strong>Email:</strong>
            <?= escape($contact['email']) ?></p>

        <p><strong>Telephone:</strong>
            <?= escape($contact['telephone']) ?></p>

        <p><strong>Company:</strong>
            <?= escape($contact['company']) ?></p>

        <p><strong>Type:</strong>
            <?= escape($contact['type']) ?></p>

        <p><strong>Assigned To:</strong>
            <?= escape($contact['assigned_name'] ?? 'Unassigned') ?></p>

        <p><strong>Created By:</strong>
            <?= escape($contact['creator_name']) ?></p>

        <p><strong>Created:</strong>
            <?= escape($contact['created_at']) ?></p>

        <p><strong>Last Updated:</strong>
            <?= escape($contact['updated_at']) ?></p>

    </section>

    <section class="contact-notes">

        <h2>Notes</h2>

        <?php foreach ($notes as $note): ?>

            <div class="note">

                <strong><?= escape($note['author']) ?></strong>

                <p><?= escape($note['comment']) ?></p>

                <small><?= escape($note['created_at']) ?></small>

            </div>

        <?php endforeach; ?>

        <?php if (empty($notes)): ?>

            <p>No notes yet.</p>

        <?php endif; ?>

        <form method="POST"
              action="contact_details.php?id=<?= $id ?>"
              data-contact-form>

            <input type="hidden" name="csrf" value="<?= $csrf ?>">
            <input type="hidden" name="action" value="note">

            <textarea name="comment"
                      placeholder="Add a note..."
                      maxlength="5000"
                      required></textarea>

            <button type="submit">Add Note</button>

        </form>

    </section>

</div>