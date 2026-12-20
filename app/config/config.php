<?php
declare(strict_types=1);

define('SITE_NAME', 'La Rue des Étoiles');
define('SITE_PUBLIC_URL', 'https://laruedesetoiles.com');
define('CURRENT_EDITION', 2);

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$isWampSubdir = str_starts_with($scriptName, '/laruedesetoiles.com/')
  || str_starts_with($requestUri, '/laruedesetoiles.com');

define('BASE_URL', $isWampSubdir ? '/laruedesetoiles.com' : '');
define('BASE_PATH', rtrim(str_replace('\\', '/', realpath(__DIR__ . '/../../') ?: (__DIR__ . '/../..')), '/') . '/');
define('APP_PATH', BASE_PATH . 'app');

function asset(string $path): string {
  return BASE_URL . '/assets/' . ltrim($path, '/');
}

function url(string $path = ''): string {
  $clean = ltrim($path, '/');
  return $clean === '' ? (BASE_URL === '' ? '/' : BASE_URL . '/') : (BASE_URL . '/' . $clean);
}

function e($value): string {
  if ($value === null) return '';
  if (is_array($value)) {
    $value = implode(', ', array_filter(array_map('strval', $value)));
  }
  return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
