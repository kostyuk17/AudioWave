<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function csrf_token(): string {
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

function csrf_field(): string {
  return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function csrf_check(): void {
  $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
  if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    http_response_code(419);
    die('CSRF token mismatch. Перезавантажте сторінку та спробуйте знову.');
  }
}

/** Безпечний редирект — тільки в межах нашого хосту. */
function safe_redirect(string $url, string $fallback = '/'): void {
  $host = $_SERVER['HTTP_HOST'] ?? '';
  $parsed = parse_url($url);
  $ok = false;
  if ($parsed !== false) {
    if (empty($parsed['host'])) {
      $ok = true; // відносний URL
    } elseif (strcasecmp($parsed['host'], $host) === 0) {
      $ok = true;
    }
  }
  header('Location: ' . ($ok ? $url : $fallback));
  exit;
}
