<?php
$config = require __DIR__ . '/config.php';

function db(): PDO {
  static $pdo = null;
  if ($pdo instanceof PDO) return $pdo;

  $config = require __DIR__ . '/config.php';
  $db = $config['db'];
  $dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=%s',
    $db['host'],
    $db['port'],
    $db['name'],
    $db['charset']
  );

  $pdo = new PDO($dsn, $db['user'], $db['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);

  return $pdo;
}

function h(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money(float $v): string {
  return number_format($v, 2, '.', ' ');
}

/**
 * Base URL for the project folder
 * Works both at domain root and in /AudioWave subfolder
 */
function base_url(string $path = ''): string {
  static $base = null;

  // Resolve the project root (../ from /inc) to a URL path relative to DOCUMENT_ROOT.
  if ($base === null) {
    $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
    $doc = $docRoot ? realpath($docRoot) : false;
    $root = realpath(__DIR__ . '/..');

    $base = '';
    if ($doc && $root) {
      $docNorm = rtrim(str_replace('\\', '/', $doc), '/');
      $rootNorm = str_replace('\\', '/', $root);

      if (strpos($rootNorm, $docNorm) === 0) {
        $rel = substr($rootNorm, strlen($docNorm));
        $rel = '/' . ltrim($rel, '/');
        $base = rtrim($rel, '/');
        if ($base === '/') $base = '';
      }
    }
  }

  $path = ltrim($path, '/');
  return $path === '' ? ($base ?: '/') : (($base ?: '') . '/' . $path);
}


function status_label(string $s): string {
  $m = ['new'=>'Новий','processing'=>'В обробці','shipped'=>'Відправлено','done'=>'Виконано','cancelled'=>'Скасовано'];
  return $m[$s] ?? $s;
}
function status_badge(string $s): string {
  return '<span class="status status-'.h($s).'">'.h(status_label($s)).'</span>';
}
