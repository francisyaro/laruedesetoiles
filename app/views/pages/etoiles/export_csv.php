<?php
declare(strict_types=1);

$starsBySlug = etoiles_all();
$filename = 'liens-qrcode-etoiles-' . date('Y-m-d') . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-store, no-cache, must-revalidate');

echo "\xEF\xBB\xBF";

$out = fopen('php://output', 'w');
if ($out === false) {
  exit;
}

fputcsv($out, ['Nom', 'Slug', 'Édition', 'Famille', 'Lien QR (public)', 'Lien court'], ';');

foreach ($starsBySlug as $slug => $star) {
  if (!is_array($star)) continue;

  $slugStr = (string)($star['slug'] ?? $slug);
  $name = star_str(v($star, 'identite.nom_complet', $slugStr));
  $edition = (string)((int) v($star, 'edition', 1));
  $famille = star_str(v($star, 'domaine_excellence.famille', ''));
  $qr = star_public_url($slugStr, $star);
  $short = star_str(v($star, 'qr.url_courte', preg_replace('#^https?://#', '', $qr)));

  fputcsv($out, [$name, $slugStr, $edition, $famille, $qr, $short], ';');
}

fclose($out);
exit;
