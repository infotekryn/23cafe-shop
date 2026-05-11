<?php
require_once __DIR__ . '/../includes/app.php';
unset($_SESSION['admin']);
flash('Admin logged out.');
redirect_to('login.php');
?>
