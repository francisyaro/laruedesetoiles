<?php
declare(strict_types=1);

final class PageController
{
  private static array $defaultMeta = [
    '/' => [
      'title' => 'La Rue des Étoiles — Ouagadougou • Célébrons nos Étoiles',
      'description' => 'La Rue des Étoiles sur l’avenue du Dr Kwamé N’Krumah à Ouagadougou rend hommage aux personnalités burkinabè et africaines d’exception.',
    ],
    '/etoiles' => [
      'title' => 'Liste des Étoiles — La Rue des Étoiles',
      'description' => 'Explorez le répertoire officiel des Étoiles honorées sur l’avenue du Dr Kwamé N’Krumah à Ouagadougou.',
    ],
    '/work' => [
      'title' => '1re édition — La Rue des Étoiles',
      'description' => 'Découvrez les 121 personnalités honorées lors de la première édition de La Rue des Étoiles à Ouagadougou.',
    ],
    '/etoiles/reglement' => [
      'title' => 'Règlement officiel — La Rue des Étoiles',
      'description' => 'Consultez le règlement officiel de la Rue des Stars : création, objectifs, organisation, comité scientifique et dispositions.',
    ],
    '/etoiles/designer-une-etoile' => [
      'title' => 'Désigner une Étoile — La Rue des Étoiles',
      'description' => 'Proposez une personnalité burkinabè ou africaine d’exception au Comité scientifique de La Rue des Étoiles.',
    ],
    '/a-propos/historique' => [
      'title' => 'Historique — La Rue des Étoiles',
      'description' => 'L’histoire, le contexte et la vision panafricaine de La Rue des Étoiles, initiée par l’Académie des SOTIGUI.',
    ],
    '/a-propos/comite-scientifique' => [
      'title' => 'Comité Scientifique — La Rue des Étoiles',
      'description' => 'Attributions, critères de sélection et membres du Comité Scientifique de La Rue des Étoiles.',
    ],
    '/a-propos/mot-du-president' => [
      'title' => 'Mot du Président de l’Académie des Sotigui — La Rue des Étoiles',
      'description' => 'Message officiel du Président de l’Académie des Sotigui sur la vocation et l’ambition de La Rue des Étoiles.',
    ],
    '/actualites' => [
      'title' => 'Actualités — La Rue des Étoiles',
      'description' => 'Suivez les temps forts, cérémonies et actualités de La Rue des Étoiles à Ouagadougou.',
    ],
    '/mediatheque' => [
      'title' => 'Médiathèque — La Rue des Étoiles',
      'description' => 'Galerie photos officielle des cérémonies, désignations et moments forts de La Rue des Étoiles.',
    ],
    '/boutique' => [
      'title' => 'Boutique — La Rue des Étoiles',
      'description' => 'Éditions souvenirs, publications et objets officiels de La Rue des Étoiles.',
    ],
    '/partenaires' => [
      'title' => 'Partenaires — La Rue des Étoiles',
      'description' => 'Institutions, partenaires culturels et soutiens engagés aux côtés de l’Académie des SOTIGUI.',
    ],
    '/contact' => [
      'title' => 'Contact — La Rue des Étoiles',
      'description' => 'Contactez l’Académie des SOTIGUI et l’équipe de La Rue des Étoiles à Ouagadougou.',
    ],
  ];

  public static function render(string $view, array $data = []): void
  {
    $current_path = $data['current_path'] ?? '/';
    $defaults = self::$defaultMeta[$current_path] ?? [
      'title' => 'La Rue des Étoiles — Ouagadougou',
      'description' => 'La Rue des Étoiles célèbre les personnalités burkinabè et africaines sur l’avenue du Dr Kwamé N’Krumah à Ouagadougou.',
    ];

    $meta = array_merge([
      'title' => $defaults['title'],
      'description' => $defaults['description'],
      'og_type' => 'website',
      'og_image' => SITE_PUBLIC_URL . '/assets/img/slide-1.jpg',
      'canonical' => SITE_PUBLIC_URL . ($current_path === '/' ? '/' : $current_path),
    ], $data['meta'] ?? []);

    $data['meta'] = $meta;
    extract($data, EXTR_SKIP);

    $viewFile = APP_PATH . '/views/' . $view;
    if (!is_file($viewFile)) {
      http_response_code(500);
      echo 'Vue introuvable : ' . e($view);
      return;
    }

    require APP_PATH . '/views/layouts/base.php';
  }
}
