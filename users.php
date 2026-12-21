<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Please log in.');
}

if (($_SESSION['role'] ?? '') !== 'Admin') {
    http_response_code(403);
    exit('Admin access required.');
}
?>
<div class="users-page">
    <div class="page-header">
        <h1>Users</h1>
        <a href="new_user.php" class="btn load">+ Add User</a>
    </div>

    <div id="message" role="alert" hidden></div>

    <div class="card">
        <table id="users-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
