<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM - Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="topbar">🐬 Dolphin CRM</header>

    <main class="login-box">
        <h1>Login</h1>
        <div id="message"></div>
        <form id="login-form">
            <input type="email" name="email" placeholder="Email address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn">Login</button>
        </form>
    </main>

    <footer class="footer">Copyright &copy; 2022 Dolphin CRM</footer>

    <script src="js/login.js"></script>
</body>
</html>
