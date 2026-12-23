<?php
// Sends logged out users to the login page.
require 'session_config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
