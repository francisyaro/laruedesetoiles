<?php
declare(strict_types=1);

$starsBySlug = etoiles_all();
$allStars = [];
$countEd1 = 0;
$countEd2 = 0;

foreach ($starsBySlug as $slug => $star) {
  if (!is_array($star)) continue;
  $star['slug'] = $star['slug'] ?? (string)$slug;
  $ed = (int) v($star, 'edition', 1);
  $star['edition'] = $ed;
  if ($ed === 1) $countEd1++;
  if ($ed === 2) $countEd2++;
  $allStars[] = $star;
}

usort($allStars, function ($a, $b) {
  $an = star_str(v($a, 'identite.nom_complet', $a['slug'] ?? ''));
  $bn = star_str(v($b, 'identite.nom_complet', $b['slug'] ?? ''));
  return mb_strtolower($an) <=> mb_strtolower($bn);
});

$requestedEdition = $_GET['edition'] ?? (string)CURRENT_EDITION;
if (!in_array($requestedEdition, ['1', '2', 'all'], true)) {
  $requestedEdition = (string)CURRENT_EDITION;
}

$requestedFamily = $_GET['famille'] ?? 'all';
$familyOptions = star_family_options();
if ($requestedFamily !== 'all' && !isset($familyOptions[$requestedFamily])) {
  $requestedFamily = 'all';
}
?>

<section class="page-hero">
  <div class="container py-4 py-lg-5">
    <nav aria-label="Fil d’Ariane">
      <ol class="breadcrumb mb-3" style="--bs-breadcrumb-divider: '›';">
        <li class="breadcrumb-item"><a class="text-white-75 text-decoration-none" href="<?= url('/') ?>">Accueil</a></li>
        <li class="breadcrumb-item active text-white-75" aria-current="page">Liste des Étoiles</li>
      </ol>
    </nav>

    <div class="row g-4 align-items-center">
      <div class="col-lg-8">
        <div class="pill mb-2"><i class="bi bi-stars"></i> Répertoire officiel</div>
        <h1 class="display-6 fw-bold mb-2">Liste des Étoiles</h1>
        <p class="lead text-white-75 mb-0">
          Recherchez une Étoile parmi les <?= count($allStars) ?> personnalités honorées, consultez sa fiche et copiez son lien QR.
        </p>
      </div>

      <div class="col-lg-4">
        <div class="card border-0 shadow-soft overflow-hidden text-dark">
          <div class="p-4 bg-white">
            <div class="fw-bold mb-1"><i class="bi bi-qr-code-scan me-1 text-danger"></i> QR Codes officiels</div>
            <div class="text-secondary small">
              Chaque stèle sur l’avenue du Dr Kwamé N’Krumah comporte un QR code pointant directement vers la fiche de l’Étoile.
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-4">
      <div class="search-bar bg-white border rounded-4 shadow-soft p-3 p-lg-4 text-dark">
        <div class="row g-2 align-items-center">
          <div class="col-lg-5">
            <label for="starSearch" class="visually-hidden">Rechercher une Étoile</label>
            <div class="input-group input-group-lg">
              <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
              <input id="starSearch" type="search" class="form-control" placeholder="Rechercher (ex : Sankara, Diop, Yennenga…)">
            </div>
          </div>

          <div class="col-md-4 col-lg-2">
            <label for="starEdition" class="visually-hidden">Filtrer par édition</label>
            <select id="starEdition" class="form-select form-select-lg">
              <option value="2" <?= $requestedEdition === '2' ? 'selected' : '' ?>>2e édition (<?= $countEd2 ?>)</option>
              <option value="1" <?= $requestedEdition === '1' ? 'selected' : '' ?>>1re édition (<?= $countEd1 ?>)</option>
              <option value="all" <?= $requestedEdition === 'all' ? 'selected' : '' ?>>Toutes (<?= count($allStars) ?>)</option>
            </select>
          </div>

          <div class="col-md-4 col-lg-3">
            <label for="starFamille" class="visually-hidden">Filtrer par famille</label>
            <select id="starFamille" class="form-select form-select-lg">
              <option value="all" <?= $requestedFamily === 'all' ? 'selected' : '' ?>>Famille : Toutes</option>
              <?php foreach ($familyOptions as $fkey => $flabel): ?>
                <option value="<?= e($fkey) ?>" <?= $requestedFamily === $fkey ? 'selected' : '' ?>><?= e($flabel) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4 col-lg-2">
            <label for="starSort" class="visually-hidden">Trier</label>
            <select id="starSort" class="form-select form-select-lg">
              <option value="az" selected>Tri : A → Z</option>
              <option value="za">Tri : Z → A</option>
            </select>
          </div>

          <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 pt-2 border-top">
            <div class="text-secondary">
              <span class="fw-bold text-dark" id="starCount"><?= $countEd2 ?></span> résultat(s) affiché(s)
            </div>
            <div class="d-flex gap-2 flex-wrap">
              <a class="btn btn-outline-dark btn-sm fw-bold" href="<?= url('etoiles/export-csv') ?>">
                Exporter CSV liens QR <i class="bi bi-download ms-1"></i>
              </a>
              <a class="btn btn-brand btn-sm text-white fw-bold" href="<?= url('etoiles/designer-une-etoile') ?>">
                Désigner une Étoile <i class="bi bi-arrow-right-short"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <?php if (count($allStars) === 0): ?>
      <div class="alert alert-warning border">
        Aucune étoile disponible pour le moment.
      </div>
    <?php endif; ?>

    <div id="emptyState" class="alert alert-light border shadow-soft text-center py-4 d-none">
      <i class="bi bi-search fs-3 text-secondary d-block mb-2"></i>
      <div class="fw-bold mb-1">Aucune Étoile ne correspond à votre recherche</div>
      <div class="text-secondary small">Essayez un autre nom ou changez d’édition / de famille.</div>
    </div>

    <div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4" id="starsGrid">
      <?php foreach ($allStars as $star): ?>
        <?php
          $slug = (string)($star['slug'] ?? '');
          $name = star_str(v($star, 'identite.nom_complet', $slug));
          $statut = star_str(v($star, 'identite.statut', ''));
          $famille = star_str(v($star, 'domaine_excellence.famille', ''));
          $famTag = star_family_slug($famille);
          $ed = (int)($star['edition'] ?? 1);

          $localUrl = url('etoiles/' . $slug);
          $publicUrl = star_public_url($slug, $star);
          $imgUrl = star_image_url($star, $slug);
        ?>

        <div class="col star-item"
             data-name="<?= e(mb_strtolower($name)) ?>"
             data-slug="<?= e($slug) ?>"
             data-famille="<?= e($famTag) ?>"
             data-edition="<?= $ed ?>">

          <div class="card star-card border-0 shadow-soft h-100">
            <a href="<?= $localUrl ?>" class="star-thumb d-block text-decoration-none">
              <img
                src="<?= $imgUrl ?>"
                alt="<?= e($name) ?>"
                loading="lazy"
                class="w-100">
            </a>

            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                  <a href="<?= $localUrl ?>" class="text-decoration-none text-dark">
                    <div class="star-name fw-bold"><?= e($name) ?></div>
                  </a>
                  <?php if ($statut !== ''): ?>
                    <div class="text-secondary small"><?= e($statut) ?></div>
                  <?php endif; ?>
                </div>
                <span class="badge text-bg-light border flex-shrink-0" title="<?= $ed ?>e édition">Éd. <?= $ed ?></span>
              </div>

              <?php if ($famille !== ''): ?>
                <div class="mt-2">
                  <span class="badge rounded-pill text-bg-light border"><?= e($famille) ?></span>
                </div>
              <?php endif; ?>

              <div class="star-actions mt-auto pt-3 d-flex gap-2 flex-wrap">
                <a class="btn btn-brand text-white fw-bold btn-sm" href="<?= $localUrl ?>">
                  Ouvrir <i class="bi bi-arrow-right-short ms-1"></i>
                </a>
                <button class="btn btn-outline-dark fw-bold btn-sm js-copy"
                        type="button"
                        data-copy="<?= e($publicUrl) ?>">
                  Copier QR <i class="bi bi-clipboard ms-1"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
      <div id="copyToast" class="toast align-items-center text-bg-dark border-0" role="status" aria-live="polite" aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body">Lien copié dans le presse-papiers</div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const searchEl = document.getElementById('starSearch');
    const editionEl = document.getElementById('starEdition');
    const sortEl = document.getElementById('starSort');
    const famEl = document.getElementById('starFamille');
    const grid = document.getElementById('starsGrid');
    const countEl = document.getElementById('starCount');
    const emptyEl = document.getElementById('emptyState');

    if (!grid) return;
    const items = Array.from(grid.querySelectorAll('.star-item'));

    function normalize(str) {
      return (str || '')
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '');
    }

    function apply() {
      const q = normalize(searchEl.value.trim());
      const fam = famEl.value;
      const ed = editionEl.value;

      const visible = items.filter(function (el) {
        const name = normalize(el.getAttribute('data-name') || '');
        const slug = normalize(el.getAttribute('data-slug') || '');
        const famTag = el.getAttribute('data-famille') || 'all';
        const itemEd = el.getAttribute('data-edition') || '1';

        const okQuery = !q || name.includes(q) || slug.includes(q);
        const okFam = (fam === 'all') || (famTag === fam);
        const okEd = (ed === 'all') || (itemEd === ed);

        const show = okQuery && okFam && okEd;
        el.classList.toggle('d-none', !show);
        return show;
      });

      visible.sort(function (a, b) {
        const an = a.querySelector('.star-name').textContent.trim();
        const bn = b.querySelector('.star-name').textContent.trim();
        return sortEl.value === 'za' ? bn.localeCompare(an, 'fr') : an.localeCompare(bn, 'fr');
      });

      visible.forEach(function (el) { grid.appendChild(el); });
      if (countEl) countEl.textContent = String(visible.length);
      if (emptyEl) emptyEl.classList.toggle('d-none', visible.length > 0);
    }

    searchEl.addEventListener('input', apply);
    editionEl.addEventListener('change', apply);
    sortEl.addEventListener('change', apply);
    famEl.addEventListener('change', apply);

    apply();
  });
</script>
