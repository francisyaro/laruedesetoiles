<?php
declare(strict_types=1);

$routes = [
  '/' => 'pages/home.php',

  '/work' => 'pages/work/index.php',

  '/a-propos/historique' => 'pages/a-propos/historique.php',
  '/a-propos/comite-scientifique' => 'pages/a-propos/comite-scientifique.php',
  '/a-propos/mot-du-president' => 'pages/a-propos/mot-du-president.php',

  '/etoiles' => 'pages/etoiles/index.php',
  '/etoiles/reglement' => 'pages/etoiles/reglement.php',
  '/etoiles/designer-une-etoile' => 'pages/etoiles/designer.php',
  '/etoiles/export-csv' => 'pages/etoiles/export_csv.php',

  '/actualites' => 'pages/actualites.php',
  '/mediatheque' => 'pages/mediatheque.php',
  '/boutique' => 'pages/boutique.php',
  '/partenaires' => 'pages/partenaires.php',
  '/contact' => 'pages/contact.php',
];
