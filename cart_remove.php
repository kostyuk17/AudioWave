<?php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/cart.php';
require_once __DIR__ . '/inc/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method Not Allowed'); }
csrf_check();
cart_remove((int)($_POST['id'] ?? 0));
safe_redirect(base_url('cart.php'), base_url('cart.php'));
