<?php
// Базова конфігурація AudioWave.
// Реальні креденшли БД задаються в inc/config.local.php (не комітиться).
$defaults = [
  'db' => [
    'host' => '127.0.0.1',
    'port' => '3306',
    'name' => 'audiowave',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4',
  ],
  'site' => [
    'name' => 'AudioWave',
  ],
];

$localFile = __DIR__ . '/config.local.php';
if (is_file($localFile)) {
  $local = require $localFile;
  if (is_array($local) && isset($local['db'])) {
    $defaults['db'] = array_merge($defaults['db'], $local['db']);
  }
  if (is_array($local) && isset($local['site'])) {
    $defaults['site'] = array_merge($defaults['site'], $local['site']);
  }
}
return $defaults;
