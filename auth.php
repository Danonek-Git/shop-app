<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in()
{
    return isset($_SESSION['user']);
}

function is_admin()
{
    return isset($_SESSION['user']) && ($_SESSION['user']['is_admin'] ?? 0) == 1;
}

function require_login()
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin()
{
    if (!is_admin()) {
        http_response_code(403);
        die('Brak uprawnień (wymagany admin).');
    }
}
