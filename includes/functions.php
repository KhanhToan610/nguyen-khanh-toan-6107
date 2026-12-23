<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function is_admin() { return !empty($_SESSION['admin_id']); }
function require_admin() {
    if (!is_admin()) { header('Location: login.php'); exit; }
}
function excerpt($text, $length = 150) {
    $text = trim(strip_tags($text));
    return mb_strlen($text) > $length ? mb_substr($text, 0, $length) . '…' : $text;
}
