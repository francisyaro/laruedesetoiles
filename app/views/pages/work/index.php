<?php
declare(strict_types=1);

$starsBySlug = etoiles_all();

$stars = [];
foreach ($starsBySlug as $slug => $star) {
  if (!is_array($star)) continue;
  $ed = (int)($star['edition'] ?? 1);
  if ($ed !== 1) continue;
  $star['slug'] = $star['slug'] ?? (string)$slug;
  $stars[] = $star;
}

usort($stars, function ($a, $b) {
  $an = star_str(v($a, 'identite.nom_complet', $a['slug'] ?? ''));
  $bn = star_str(v($b, 'identite.nom_complet', $b['slug'] ?? ''));
  return mb_strtolower($an) <=> mb_strtolower($bn);
});

$total = count($stars);
?>

<section class="page-hero">
  <div class="container py-4 py-lg-5">
    <nav aria-label="Fil d’Ariane">
      <ol class="breadcrumb mb-3" style="--bs-breadcrumb-divider:'›';">
        <li class="breadcrumb-item"><a class="text-white-75 text-decoration-none" href="<?= url('/') ?>">Accueil</a></li>
        <li class="breadcrumb-item"><a class="text-white-75 text-decoration-none" href="<?= url('etoiles') ?>">Étoiles</a></li>
        <li class="breadcrumb-item active text-white-75" aria-current="page">1re édition</li>
      </ol>
    </nav>

    <div class="row g-4 align-items-center">
      <div class="col-lg-8">
        <div class="pill mb-2"><i class="bi bi-clock-history"></i> Archives officielles</div>
        <h1 class="display-6 fw-bold mb-2">Étoiles — 1re édition</h1>
        <p class="lead text-white-75 mb-0">Liste historique des personnalités honorées lors de la première édition (liens QR <code>/work</code>).</p>
      </div>
      <div class="col-lg-4">
        <div class="card border-0 shadow-soft text-dark">
          <div class="p-4 bg-white">
            <div class="fw-bold mb-1"><i class="bi bi-people me-1 text-danger"></i> 1re édition</div>
            <div class="text-secondary"><span class="fw-bold text-dark" id="count"><?= $total ?></span> étoile(s)</div>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-4 bg-white border rounded-4 shadow-soft p-3 p-lg-4">
      <label for="q" class="visually-hidden">Rechercher une étoile de la 1re édition</label>
      <div class="input-group input-group-lg">
        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        <input id="q" type="search" class="form-control" placeholder="Rechercher une étoile (nom, slug…)">
      </div>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4" id="grid">
      <?php foreach ($stars as $star): ?>
        <?php
          $slug = (string)($star['slug'] ?? '');
          $name = star_str(v($star, 'identite.nom_complet', $slug));
          $statut = star_str(v($star, 'identite.statut', ''));
          $imgUrl = star_image_url($star, $slug);
          $workLocal = url('work/' . $slug);
          $workPublic = SITE_PUBLIC_URL . '/work/' . $slug . '/';
        ?>
        <div class="col item"
             data-name="<?= e(mb_strtolower($name)) ?>"
             data-slug="<?= e($slug) ?>">
          <div class="card star-card border-0 shadow-soft h-100">
            <a href="<?= $workLocal ?>" class="star-thumb d-block text-decoration-none">
              <img
                src="<?= $imgUrl ?>"
                alt="<?= e($name) ?>"
                loading="lazy"
                class="w-100">
            </a>
            <div class="card-body d-flex flex-column">
              <a href="<?= $workLocal ?>" class="text-decoration-none text-dark">
                <div class="fw-bold star-name"><?= e($name) ?></div>
              </a>
              <div class="text-secondary small"><?= e($statut !== '' ? $statut : '1re édition') ?></div>

              <div class="star-actions mt-auto pt-3 d-flex gap-2 flex-wrap">
                <a class="btn btn-brand text-white fw-bold btn-sm" href="<?= $workLocal ?>">
                  Ouvrir <i class="bi bi-arrow-right-short ms-1"></i>
                </a>
                <button class="btn btn-outline-dark fw-bold btn-sm js-copy"
                        type="button"
                        data-copy="<?= e($workPublic) ?>">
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
    const q = document.getElementById('q');
    const grid = document.getElementById('grid');
    if (!q || !grid) return;

    const items = Array.from(grid.querySelectorAll('.item'));
    const count = document.getElementById('count');

    function norm(s) {
      return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }

    function apply() {
      const query = norm(q.value.trim());
      let visible = 0;
      items.forEach(function (el) {
        const name = norm(el.dataset.name || '');
        const slug = norm(el.dataset.slug || '');
        const show = !query || name.includes(query) || slug.includes(query);
        el.classList.toggle('d-none', !show);
        if (show) visible++;
      });
      if (count) count.textContent = String(visible);
    }

    q.addEventListener('input', apply);
    apply();
  });
</script>
