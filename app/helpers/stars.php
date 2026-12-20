<?php
declare(strict_types=1);

function v(array $arr, string $path, $default = null) {
  $keys = explode('.', $path);
  $cur = $arr;
  foreach ($keys as $k) {
    if (!is_array($cur) || !array_key_exists($k, $cur)) {
      return $default;
    }
    $cur = $cur[$k];
  }
  return $cur;
}

function star_str($value): string {
  if ($value === null) return '';
  if (is_array($value)) {
    return implode(' • ', array_filter(array_map('strval', $value), fn($s) => $s !== ''));
  }
  return trim((string)$value);
}

function initials_from_name(string $name): string {
  $name = trim(preg_replace('/\s+/', ' ', $name) ?? '');
  if ($name === '') return '★';

  $name = preg_replace('/\bdit\b/i', '', $name) ?? $name;
  $name = str_replace(['/', '—', '-', '  '], ' ', $name);
  $name = trim(preg_replace('/\s+/', ' ', $name) ?? '');

  $parts = preg_split('/\s+/', $name) ?: [];
  $parts = array_values(array_filter($parts, fn($p) => $p !== '' && mb_strlen($p) > 1));

  $first = $parts[0] ?? $name;
  $last  = $parts[count($parts) - 1] ?? $first;

  $i1 = mb_strtoupper(mb_substr($first, 0, 1));
  $i2 = mb_strtoupper(mb_substr($last, 0, 1));
  return ($i1 === $i2) ? $i1 : ($i1 . $i2);
}

function color_from_slug(string $slug): array {
  $h = hexdec(substr(md5($slug), 0, 6));
  $hue = $h % 360;
  return [
    "hsl({$hue} 65% 92%)",
    "hsl({$hue} 65% 78%)",
    "hsl({$hue} 55% 26%)"
  ];
}

function fallback_svg_data_uri(string $name, string $slug): string {
  [$bg, $ring, $fg] = color_from_slug($slug);
  $initials = e(initials_from_name($name));

  $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="400" height="500" viewBox="0 0 400 500">
  <defs>
    <linearGradient id="g" x1="0" x2="1" y1="0" y2="1">
      <stop offset="0" stop-color="$bg"/>
      <stop offset="1" stop-color="white"/>
    </linearGradient>
  </defs>
  <rect width="400" height="500" rx="28" fill="url(#g)"/>
  <circle cx="200" cy="205" r="105" fill="white" opacity="0.92"/>
  <circle cx="200" cy="205" r="105" fill="none" stroke="$ring" stroke-width="10"/>
  <text x="200" y="235" text-anchor="middle"
    font-family="system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif"
    font-size="76" font-weight="900" fill="$fg" letter-spacing="2">$initials</text>
  <text x="200" y="388" text-anchor="middle"
    font-family="system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif"
    font-size="14" font-weight="800" fill="$fg">LA RUE DES ÉTOILES</text>
  <text x="200" y="412" text-anchor="middle"
    font-family="system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif"
    font-size="12" font-weight="600" fill="rgba(0,0,0,.55)">Ouagadougou • Avenue Dr Kwamé N’Krumah</text>
</svg>
SVG;

  return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
}

function star_image_url(array $star, string $slug): string {
  $name = star_str(v($star, 'identite.nom_complet', $slug));
  $path = star_str(v($star, 'photo.path', ''));

  if ($path !== '') {
    $clean = ltrim($path, '/');
    if (is_file(BASE_PATH . 'assets/' . $clean)) {
      return asset($clean);
    }
  }
  return fallback_svg_data_uri($name, $slug);
}

function star_public_url(string $slug, array $star = []): string {
  $qr = star_str(v($star, 'qr.url_publique', ''));
  if ($qr !== '') {
    return $qr;
  }
  return SITE_PUBLIC_URL . '/etoiles/' . $slug;
}

/**
 * Normalise les 47 libellés de familles du JSON vers les 5 familles officielles.
 */
function star_family_slug(string $famille): string {
  $n = mb_strtolower(trim($famille));
  if ($n === '') return 'civisme';

  if (str_contains($n, 'sport')) return 'sports';
  if (
    str_contains($n, 'art') ||
    str_contains($n, 'culture') ||
    str_contains($n, 'journalis') ||
    str_contains($n, 'littérature') ||
    str_contains($n, 'litterature') ||
    str_contains($n, 'communication')
  ) {
    return 'art';
  }
  if (
    str_contains($n, 'défense') ||
    str_contains($n, 'defense') ||
    str_contains($n, 'sécurité') ||
    str_contains($n, 'securite')
  ) {
    return 'defense';
  }
  if (
    str_contains($n, 'science') ||
    str_contains($n, 'savoir') ||
    str_contains($n, 'éducation') ||
    str_contains($n, 'education') ||
    str_contains($n, 'recherche') ||
    str_contains($n, 'santé') ||
    str_contains($n, 'sante') ||
    str_contains($n, 'économie') ||
    str_contains($n, 'economie') ||
    str_contains($n, 'entrepreneuriat') ||
    str_contains($n, 'environnement') ||
    str_contains($n, 'enseignement') ||
    str_contains($n, 'histoire')
  ) {
    return 'sciences';
  }
  return 'civisme';
}

function star_family_options(): array {
  return [
    'sciences' => 'Sciences & savoirs endogènes',
    'sports'   => 'Sports & loisirs',
    'art'      => 'Art & culture',
    'defense'  => 'Défense & sécurité',
    'civisme'  => 'Citoyenneté & panafricanisme',
  ];
}
