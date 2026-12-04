<?php
session_start();
define('USERS_FILE', __DIR__ . '/../data/users.json');

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function clean($v) { return trim(preg_replace('/\s+/', ' ', (string)($v ?? ''))); }

function load_users() {
    if (!file_exists(USERS_FILE)) return [];
    return json_decode(file_get_contents(USERS_FILE), true) ?: [];
}
function save_users($users) {
    file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT), LOCK_EX);
}
function find_user($email) {
    foreach (load_users() as $u) if (strcasecmp($u['email'], $email) === 0) return $u;
    return null;
}
function field_error($errors, $key) {
    return isset($errors[$key]) ? '<p class="msg" role="alert">' . e($errors[$key]) . '</p>' : '';
}
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_ok() {
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

// Images: drop your own file into assets/ named photo.(jpg|jpeg|png|webp) and barcode.(svg|png|jpg|webp)
function asset_url($base) {
    foreach (glob(__DIR__ . '/../assets/' . $base . '.*') as $f) return 'assets/' . basename($f);
    return '';
}
