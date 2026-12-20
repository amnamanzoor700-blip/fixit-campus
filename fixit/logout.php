<?php
require __DIR__ . '/inc/config.php';
$_SESSION = [];
session_destroy();
session_start();
flash('You have been logged out.');
header('Location: index.php');
exit;