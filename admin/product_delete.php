<?php
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/auth.php';
require_once __DIR__ . '/../inc/csrf.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  header('Allow: POST');
  exit('Method Not Allowed');
}
csrf_check();

$id = (int)($_POST['id'] ?? 0);
if ($id > 0) {
  $stmt = db()->prepare('DELETE FROM products WHERE id = :id');
  $stmt->execute([':id' => $id]);
}
safe_redirect(base_url('admin/products.php'), base_url('admin/products.php'));
