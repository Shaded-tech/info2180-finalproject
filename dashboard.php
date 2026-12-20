<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Dolphin CRM</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <header class="topbar">🐬 Dolphin CRM</header>

    <div class="layout">
        <nav class="sidebar" aria-label="Main">
            <a href="dashboard.php" class="active">Home</a>
            <a href="new_contact.php">New Contact</a>
            <a href="users.php">Users</a>
            <hr>
            <a href="logout.php">Logout</a>
        </nav>

        <!-- Dashboard section -->
        <main id="dashboard" class="content">
            <div class="page-head">
                <h1>Dashboard</h1>
                <a href="new_contact.php" class="btn btn-primary">+ Add Contact</a>
            </div>

            <section class="card">
                <div class="filters" role="tablist" aria-label="Filter contacts">
                    <strong class="filters-label">Filter By:</strong>
                    <button type="button" class="filter active" data-filter="all">All</button>
                    <button type="button" class="filter" data-filter="sales">Sales Leads</button>
                    <button type="button" class="filter" data-filter="support">Support</button>
                    <button type="button" class="filter" data-filter="assigned">Assigned to me</button>
                </div>

                <table class="contacts">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Company</th>
                            <th>Type</th>
                            <th><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody id="contacts-body"></tbody>
                </table>
                <p id="contacts-status" class="status" role="status"></p>
            </section>
        </main>
    </div>

    <script src="js/dashboard.js"></script>
</body>
</html>
