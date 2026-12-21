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
<div class="new-user-page">
    <div class="page-header">
        <h1>New User</h1>
        <a href="users.php" class="load">Back to Users</a>
    </div>

    <div class="card">
        <div id="message" role="alert" hidden></div>

        <form id="new-user-form" novalidate>
            <div class="form-row">
                <div>
                    <label for="firstname">First Name</label>
                    <input type="text" id="firstname" name="firstname" placeholder="Jane" maxlength="50" required>
                </div>
                <div>
                    <label for="lastname">Last Name</label>
                    <input type="text" id="lastname" name="lastname" placeholder="Doe" maxlength="50" required>
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="something@example.com" maxlength="100" required>
                </div>
                <div>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
            </div>

            <label for="role">Role</label>
            <select id="role" name="role">
                <option value="Member">Member</option>
                <option value="Admin">Admin</option>
            </select>

            <button type="submit" class="btn">Save</button>
        </form>
    </div>
</div>
