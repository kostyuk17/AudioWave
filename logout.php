<?php
if (session_status() === PHP_SESSION_NONE) session_start();
unset($_SESSION['user']);
unset($_SESSION['cart']);
session_regenerate_id(true);

require_once __DIR__ . '/inc/db.php';
header('Location: ' . base_url('index.php'));
exit;
