<?php
require_once 'includes/app.php';
unset($_SESSION['user']);
flash('Logged out.');
redirect_to('index.php');
?>
