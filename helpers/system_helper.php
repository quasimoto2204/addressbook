<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function e($v)
{
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path)
{
    $base = defined('BASE_URL') ? BASE_URL : '';
    header('Location: ' . $base . $path);
    exit;
}


function csrf_token()
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field()
{
    echo '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}
function verify_csrf()
{
    if (!isset($_POST['_token']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['_token'])) {
        http_response_code(419);
        exit('CSRF token mismatch');
    }
}
