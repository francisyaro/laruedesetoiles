<?php
$pageTitle = $meta['title'] ?? 'La Rue des Étoiles — Ouagadougou';
$pageDesc  = $meta['description'] ?? 'La Rue des Étoiles célèbre les personnalités burkinabè et africaines sur l’avenue du Dr Kwamé N’Krumah à Ouagadougou.';
$ogType    = $meta['og_type'] ?? 'website';
$ogImage   = $meta['og_image'] ?? (SITE_PUBLIC_URL . '/assets/img/slide-1.jpg');
$canonical = $meta['canonical'] ?? SITE_PUBLIC_URL . '/';
?>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDesc) ?>" />
  <link rel="canonical" href="<?= e($canonical) ?>" />

  <!-- Open Graph / Réseaux sociaux -->
  <meta property="og:locale" content="fr_FR" />
  <meta property="og:site_name" content="<?= e(SITE_NAME) ?>" />
  <meta property="og:type" content="<?= e($ogType) ?>" />
  <meta property="og:title" content="<?= e($pageTitle) ?>" />
  <meta property="og:description" content="<?= e($pageDesc) ?>" />
  <meta property="og:url" content="<?= e($canonical) ?>" />
  <meta property="og:image" content="<?= e($ogImage) ?>" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= e($pageTitle) ?>" />
  <meta name="twitter:description" content="<?= e($pageDesc) ?>" />
  <meta name="twitter:image" content="<?= e($ogImage) ?>" />
  <meta name="theme-color" content="#c40014" />

  <link rel="icon" type="image/png" href="<?= asset('img/logo-Rue-des-Etoiles.png') ?>" />
  <link rel="stylesheet" href="<?= asset('vendor/bootstrap/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= asset('vendor/bootstrap-icons/bootstrap-icons.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/styles.css') ?>">
</head>
