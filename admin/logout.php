<?php
// admin/logout.php
require_once dirname(__DIR__) . '/functions.php';
start_session();
if(is_logged_in()) log_activity('Logged out');
session_destroy();
header('Location: ' . BASE_PATH . '/admin/login.php');
exit;
