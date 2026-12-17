<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'Admin';
echo 'Logged in as test ' . $_SESSION['role'];;