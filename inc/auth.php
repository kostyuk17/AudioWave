<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function require_login(): void {
  if (empty($_SESSION['user'])) {
    header('Location: ' . base_url('login.php'));
    exit;
  }
}

function is_admin(): bool {
  return !empty($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'admin';
}

function is_customer(): bool {
  return !empty($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'customer';
}

function require_admin(): void {
  if (!is_admin()) {
    header('Location: ' . base_url('login.php'));
    exit;
  }
}

function require_customer(): void {
  if (!is_customer()) {
    header('Location: ' . base_url('login.php'));
    exit;
  }
}
