<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Please log in.');
}
?>
<div class="new-contact-page">
    <div class="page-header">
        <h1>New Contact</h1>
        <a href="dashboard.php" class="load">Back to Dashboard</a>
    </div>

    <div class="card">
        <div id="message" role="alert" hidden></div>

        <form id="contact-form" novalidate>
            <label for="title">Title</label>
            <select id="title" name="title">
                <option value="Mr">Mr</option>
                <option value="Mrs">Mrs</option>
                <option value="Ms">Ms</option>
                <option value="Dr">Dr</option>
                <option value="Prof">Prof</option>
            </select>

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
                    <label for="telephone">Telephone</label>
                    <input type="text" id="telephone" name="telephone" maxlength="20" required>
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label for="company">Company</label>
                    <input type="text" id="company" name="company" maxlength="100" required>
                </div>
                <div>
                    <label for="type">Type</label>
                    <select id="type" name="type">
                        <option value="Sales Lead">Sales Lead</option>
                        <option value="Support">Support</option>
                    </select>
                </div>
            </div>

            <label for="assigned_to">Assigned To</label>
            <select id="assigned_to" name="assigned_to"></select>

            <button type="submit" class="btn">Save</button>
        </form>
    </div>
</div>
