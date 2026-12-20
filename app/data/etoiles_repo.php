<?php
declare(strict_types=1);

function etoiles_data_path(): string {
  return BASE_PATH . 'data/etoiles.json';
}

function etoiles_all(): array {
  static $cache = null;
  if ($cache !== null) {
    return $cache;
  }

  $path = etoiles_data_path();
  if (!is_file($path)) {
    $cache = [];
    return $cache;
  }

  $json = file_get_contents($path);
  if ($json === false) {
    $cache = [];
    return $cache;
  }

  $data = json_decode($json, true);
  $cache = is_array($data) ? $data : [];
  return $cache;
}

function etoile_find_by_slug(string $slug): ?array {
  $all = etoiles_all();
  if (!isset($all[$slug]) || !is_array($all[$slug])) {
    return null;
  }
  $star = $all[$slug];
  $star['slug'] = $star['slug'] ?? $slug;
  return $star;
}
