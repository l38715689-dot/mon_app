<?php
include_once 'db.php';
include_once 'session_manager.php';

if (is_logged_in()) {
    header('Location: tableaudebord.php');
    exit();
}

require_once 'login.php';
exit();
