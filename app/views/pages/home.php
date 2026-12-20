<?php
declare(strict_types=1);

$allStars = etoiles_all();
$totalStars = count($allStars);
$featuredSlugs = [
  'thomas-sankara',
  'yennenga',
  'cheikh-anta-diop',
  'cheick-ahmed-al-hassan-sanou-dit-iron-biby',
];
$featured = [];
foreach ($featuredSlugs as $fs) {
  if (isset($allStars[$fs]) && is_array($allStars[$fs])) {
    $item = $allStars[$fs];
    $item['slug'] = $item['slug'] ?? $fs;
    $featured[] = $item;
  }
}
if (count($featured) < 4) {
  foreach ($allStars as $slug => $star) {
    if (!is_array($star) || in_array($slug, $featuredSlugs, true)) continue;
    $star['slug'] = $star['slug'] ?? (string)$slug;
    $featured[] = $star;
    if (count($featured) >= 4) break;
  }
}
?>

<section class="hero-slider">
  <div id="homeCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6500">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Diapositive 1"></button>
      <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="1" aria-label="Diapositive 2"></button>
      <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="2" aria-label="Diapositive 3"></button>
    </div>

    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="slide-bg" style="background-image:url('<?= asset('img/slide-1.jpg') ?>');"></div>
        <div class="overlay"></div>
        <div class="container content">
          <div class="row">
            <div class="col-lg-7">
              <div class="hero-badge mb-3"><i class="bi bi-stars"></i> Ouagadougou • La Rue des Étoiles</div>
              <h1 class="hero-title mb-3">Célébrons nos Étoiles</h1>
              <p class="hero-lead mb-4">
                Un hommage durable aux personnalités burkinabè et africaines sur l’avenue du Dr Kwamé N’Krumah. Découvrez leurs parcours et leur impact.
              </p>
              <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-brand btn-lg text-white fw-bold" href="<?= url('etoiles') ?>">
                  Explorer les Étoiles <i class="bi bi-arrow-right-short"></i>
                </a>
                <a class="btn btn-outline-light btn-lg fw-bold" href="<?= url('a-propos/historique') ?>">
                  Découvrir l’historique
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="slide-bg" style="background-image:url('<?= asset('img/slide-2.jpg') ?>');"></div>
        <div class="overlay"></div>
        <div class="container content">
          <div class="row">
            <div class="col-lg-7">
              <div class="hero-badge mb-3"><i class="bi bi-qr-code-scan"></i> QR Codes officiels</div>
              <h2 class="hero-title mb-3">Accès rapide aux fiches</h2>
              <p class="hero-lead mb-4">
                Scannez un QR Code sur l’avenue du Dr Kwamé N’Krumah et consultez instantanément la biographie de l’Étoile honorée.
              </p>
              <a class="btn btn-brand btn-lg text-white fw-bold" href="<?= url('etoiles') ?>">
                Rechercher une étoile <i class="bi bi-search ms-1"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="slide-bg" style="background-image:url('<?= asset('img/slide-3.jpg') ?>');"></div>
        <div class="overlay"></div>
        <div class="container content">
          <div class="row">
            <div class="col-lg-7">
              <div class="hero-badge mb-3"><i class="bi bi-award"></i> À titre vivant &amp; posthume</div>
              <h2 class="hero-title mb-3">Une vision durable</h2>
              <p class="hero-lead mb-4">
                « Les Étoiles seront honorées à titre vivant mais aussi à titre posthume. »
              </p>
              <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-light btn-lg fw-bold" href="<?= url('etoiles/reglement') ?>">
                  Lire le règlement
                </a>
                <a class="btn btn-brand btn-lg text-white fw-bold" href="<?= url('etoiles/designer-une-etoile') ?>">
                  Désigner une Étoile <i class="bi bi-arrow-right-short"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Précédent</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Suivant</span>
    </button>
  </div>
</section>

<!-- Chiffres clés -->
<section class="py-5">
  <div class="container">
    <div class="row g-3 mb-5">
      <div class="col-6 col-lg-3">
        <div class="stat-card shadow-soft">
          <div class="stat-number"><?= $totalStars ?></div>
          <div class="fw-bold mt-1">Étoiles honorées</div>
          <div class="small text-secondary">Figures burkinabè et africaines</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card shadow-soft">
          <div class="stat-number">2</div>
          <div class="fw-bold mt-1">Éditions officielles</div>
          <div class="small text-secondary">Évènement annuel à Ouagadougou</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card shadow-soft">
          <div class="stat-number">5</div>
          <div class="fw-bold mt-1">Familles d’excellence</div>
          <div class="small text-secondary">Arts, sciences, sports, défense, civisme</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card shadow-soft">
          <div class="stat-number">11</div>
          <div class="fw-bold mt-1">Membres du Comité</div>
          <div class="small text-secondary">Comité scientifique indépendant</div>
        </div>
      </div>
    </div>

    <!-- Présentation + accès rapide -->
    <div class="row g-4 mb-5">
      <div class="col-lg-8">
        <div class="p-4 p-lg-5 bg-white rounded-4 border shadow-soft h-100">
          <div class="pill mb-2"><i class="bi bi-geo-alt-fill"></i> Avenue du Dr Kwamé N’Krumah</div>
          <h2 class="fw-bold mb-3">Bienvenue sur La Rue des Étoiles</h2>
          <p class="text-secondary mb-3">
            Initiée par l’Académie des SOTIGUI, La Rue des Étoiles met en lumière les personnalités qui ont marqué l’histoire du Burkina Faso, de l’Afrique et de la diaspora par leur excellence, leur créativité et leur engagement.
          </p>
          <p class="text-secondary mb-4">
            Chaque stèle en marbre sur l’avenue porte une étoile gravée ainsi qu’un QR code permettant aux visiteurs d’accéder instantanément à la biographie de la personnalité célébrée.
          </p>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-brand text-white fw-bold" href="<?= url('a-propos/mot-du-president') ?>">
              Mot du Président <i class="bi bi-arrow-right-short"></i>
            </a>
            <a class="btn btn-outline-dark fw-bold" href="<?= url('a-propos/comite-scientifique') ?>">
              Comité Scientifique
            </a>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="p-4 bg-white rounded-4 border shadow-soft h-100 d-flex flex-column">
          <div class="pill mb-3"><i class="bi bi-lightning-charge"></i> Accès rapide</div>
          <div class="d-grid gap-2">
            <a class="btn btn-brand text-white fw-bold" href="<?= url('etoiles') ?>">Liste des Étoiles</a>
            <a class="btn btn-outline-dark fw-bold" href="<?= url('work') ?>">Archives — 1re édition</a>
            <a class="btn btn-outline-dark fw-bold" href="<?= url('etoiles/designer-une-etoile') ?>">Désigner une Étoile</a>
            <a class="btn btn-outline-dark fw-bold" href="<?= url('etoiles/reglement') ?>">Consulter le règlement</a>
            <a class="btn btn-outline-dark fw-bold" href="<?= url('mediatheque') ?>">Médiathèque</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Étoiles à la une -->
    <?php if (!empty($featured)): ?>
      <div class="mb-5">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
          <div>
            <div class="pill mb-2"><i class="bi bi-star-fill"></i> À découvrir</div>
            <h2 class="h3 fw-bold mb-0">Étoiles à la une</h2>
          </div>
          <a class="btn btn-outline-dark fw-bold btn-sm" href="<?= url('etoiles') ?>">
            Voir les <?= $totalStars ?> Étoiles <i class="bi bi-arrow-right-short"></i>
          </a>
        </div>

        <div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-lg-4">
          <?php foreach ($featured as $star): ?>
            <?php
              $fSlug = (string)$star['slug'];
              $fName = star_str(v($star, 'identite.nom_complet', $fSlug));
              $fFam  = star_str(v($star, 'domaine_excellence.famille', ''));
              $fImg  = star_image_url($star, $fSlug);
              $fFb   = fallback_svg_data_uri($fName, $fSlug);
            ?>
            <div class="col">
              <a href="<?= url('etoiles/' . $fSlug) ?>" class="card star-card border-0 shadow-soft h-100 text-decoration-none text-dark">
                <div class="star-thumb">
                  <img src="<?= $fImg ?>" alt="<?= e($fName) ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= $fFb ?>';">
                </div>
                <div class="card-body">
                  <div class="fw-bold star-name"><?= e($fName) ?></div>
                  <?php if ($fFam !== ''): ?>
                    <div class="small text-secondary mt-1"><?= e($fFam) ?></div>
                  <?php endif; ?>
                </div>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Les 5 familles d'excellence -->
    <div>
      <div class="mb-3">
        <div class="pill mb-2"><i class="bi bi-layers"></i> Catégories</div>
        <h2 class="h3 fw-bold mb-0">Les 5 familles d’excellence</h2>
      </div>
      <div class="row g-3">
        <?php
          $families = [
            ['key' => 'sciences', 'icon' => 'bi-mortarboard', 'title' => 'Sciences & savoirs endogènes', 'desc' => 'Santé, éducation, recherche, économie, gouvernance et savoirs traditionnels.'],
            ['key' => 'sports',   'icon' => 'bi-trophy',      'title' => 'Sports & loisirs',             'desc' => 'Athlétisme, cyclisme, football, force athlétique et disciplines sportives.'],
            ['key' => 'art',      'icon' => 'bi-music-note-beamed', 'title' => 'Art & culture',          'desc' => 'Musique, cinéma, théâtre, médias, danse, littérature, sculpture et mode.'],
            ['key' => 'defense',  'icon' => 'bi-shield-check','title' => 'Défense & sécurité',           'desc' => 'Armée, forces de sécurité, volontaires et figures de bravoure nationale.'],
            ['key' => 'civisme',  'icon' => 'bi-globe-africa','title' => 'Citoyenneté & panafricanisme', 'desc' => 'Civisme, leadership, droits humains, traditions et idéaux panafricains.'],
          ];
        ?>
        <?php foreach ($families as $fam): ?>
          <div class="col-md-6 col-lg-4">
            <a href="<?= url('etoiles?famille=' . $fam['key'] . '&edition=all') ?>" class="text-decoration-none text-dark d-block h-100">
              <div class="family-card shadow-soft">
                <div class="d-flex align-items-center gap-3 mb-2">
                  <div class="quote-mark" style="font-size: 20px;"><i class="bi <?= $fam['icon'] ?>"></i></div>
                  <div class="fw-bold"><?= e($fam['title']) ?></div>
                </div>
                <p class="small text-secondary mb-0"><?= e($fam['desc']) ?></p>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
