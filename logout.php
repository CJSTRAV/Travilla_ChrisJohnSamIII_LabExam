<?php
require __DIR__ . '/includes/helpers.php';
$_SESSION = [];
if (ini_get('session.use_cookies')) setcookie(session_name(), '', time() - 3600, '/');
session_destroy();
header('Location: login.php?out=1'); exit;
