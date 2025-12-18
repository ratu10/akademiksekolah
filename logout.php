<?php
require_once 'config/database.php';
require_once 'config/constants.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

logout();
?>
