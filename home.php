<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="topbar">🐬 Dolphin CRM</header>

    <div class="layout">
        <nav class="sidebar">
            <a href="dashboard.php" class="load">Home</a>
            <a href="new_contact.php" class="load">New Contact</a>
            <?php if (($_SESSION['role'] ?? '') === 'Admin'): ?>
                <a href="users.php" class="load">Users</a>
            <?php endif; ?>
            <hr>
            <a href="logout.php">Logout</a>
        </nav>

        <main id="content"></main>
    </div>

    <script src="js/app.js"></script>
    <script src="js/contact_details.js"></script>
    <script src="js/users.js"></script>
    <script src="js/new_contacts.js"></script>
</body>
</html>
