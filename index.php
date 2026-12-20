<?php
declare(strict_types=1);

require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/config/routes.php';
require_once __DIR__ . '/app/controllers/PageController.php';
require_once __DIR__ . '/app/data/etoiles_repo.php';
require_once __DIR__ . '/app/helpers/stars.php';

// En-têtes de sécurité HTTP
if (!headers_sent()) {
  header('X-Content-Type-Options: nosniff');
  header('X-Frame-Options: SAMEORIGIN');
  header('Referrer-Policy: strict-origin-when-cross-origin');
  header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

$path = $uri;
if (BASE_URL !== '' && str_starts_with($path, BASE_URL)) {
  $path = substr($path, strlen(BASE_URL));
}

$path = '/' . trim($path, '/');

/**
 * 0) Endpoints non-HTML (export CSV, sitemap.xml)
 */
if ($path === '/etoiles/export-csv') {
  require APP_PATH . '/views/pages/etoiles/export_csv.php';
  exit;
}

if ($path === '/sitemap.xml') {
  header('Content-Type: application/xml; charset=UTF-8');
  $staticUrls = [
    '/',
    '/etoiles',
    '/work',
    '/etoiles/reglement',
    '/etoiles/designer-une-etoile',
    '/a-propos/historique',
    '/a-propos/comite-scientifique',
    '/a-propos/mot-du-president',
    '/actualites',
    '/mediatheque',
    '/boutique',
    '/partenaires',
    '/contact',
  ];
  echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
  echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
  foreach ($staticUrls as $u) {
    $loc = SITE_PUBLIC_URL . $u;
    $prio = ($u === '/') ? '1.0' : (($u === '/etoiles') ? '0.9' : '0.7');
    echo "  <url><loc>" . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . "</loc><priority>{$prio}</priority></url>\n";
  }
  foreach (etoiles_all() as $slug => $star) {
    if (!is_array($star)) continue;
    $loc = SITE_PUBLIC_URL . '/etoiles/' . rawurlencode((string)$slug);
    echo "  <url><loc>" . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . "</loc><priority>0.8</priority></url>\n";
  }
  echo "</urlset>\n";
  exit;
}

/**
 * 1) Routes dynamiques : /etoiles/{slug} et /work/{slug} (rétrocompatibilité QR codes)
 */
if (preg_match('#^/(etoiles|work)/([a-z0-9\-]+)$#', $path, $m) && !isset($routes[$path])) {
  $slug = $m[2];
  $star = etoile_find_by_slug($slug);

  if ($star !== null) {
    $starName = star_str(v($star, 'identite.nom_complet', $slug));
    $starResume = star_str(v($star, 'argumentaire.resume', ''));
    $starPhotoPath = star_str(v($star, 'photo.path', ''));
    $ogImage = ($starPhotoPath !== '' && is_file(BASE_PATH . 'assets/' . ltrim($starPhotoPath, '/')))
      ? (SITE_PUBLIC_URL . '/assets/' . ltrim($starPhotoPath, '/'))
      : (SITE_PUBLIC_URL . '/assets/img/slide-1.jpg');

    PageController::render('pages/etoiles/show.php', [
      'current_path' => $path,
      'slug' => $slug,
      'star' => $star,
      'meta' => [
        'title' => $starName . ' — La Rue des Étoiles',
        'description' => $starResume !== '' ? $starResume : ('Découvrez le parcours et l’hommage rendu à ' . $starName . ' sur La Rue des Étoiles à Ouagadougou.'),
        'og_type' => 'profile',
        'og_image' => $ogImage,
        'canonical' => SITE_PUBLIC_URL . '/etoiles/' . $slug,
      ],
    ]);
    exit;
  }

  http_response_code(404);
  PageController::render('pages/404.php', [
    'current_path' => $path,
    'meta' => [
      'title' => '404 — Page introuvable • La Rue des Étoiles',
      'description' => 'La fiche ou la page demandée n’existe pas sur La Rue des Étoiles.',
    ],
  ]);
  exit;
}

/**
 * 2) Routes statiques
 */
$view = $routes[$path] ?? null;

if ($view === null) {
  http_response_code(404);
  $view = 'pages/404.php';
  PageController::render($view, [
    'current_path' => $path,
    'meta' => [
      'title' => '404 — Page introuvable • La Rue des Étoiles',
      'description' => 'La page demandée n’existe pas ou a été déplacée.',
    ],
  ]);
  exit;
}

PageController::render($view, [
  'current_path' => $path,
]);
