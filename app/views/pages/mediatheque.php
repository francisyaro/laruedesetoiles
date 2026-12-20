<?php
$gallery = [
  ['src' => 'img/Rue-des-etoiles-Ministre.jpg', 'title' => 'Cérémonie officielle — Présence institutionnelle'],
  ['src' => 'img/Rue-des-etoiles-Designation1.jpg', 'title' => 'Désignation des Étoiles — Temps fort 1'],
  ['src' => 'img/Rue-des-Etoiles-Designation2.jpg', 'title' => 'Désignation des Étoiles — Temps fort 2'],
  ['src' => 'img/Rue-des-Etoiles-Designation3.jpg', 'title' => 'Désignation des Étoiles — Temps fort 3'],
  ['src' => 'img/Rue-des-Etoiles-Designation4.jpg', 'title' => 'Désignation des Étoiles — Temps fort 4'],
  ['src' => 'img/Rue-des-Etoiles-Designation5.jpg', 'title' => 'Désignation des Étoiles — Temps fort 5'],
  ['src' => 'img/Rue-des-Etoiles-Designation6.jpg', 'title' => 'Désignation des Étoiles — Temps fort 6'],
  ['src' => 'img/a-propos-laruedesstars-bg-1.jpg', 'title' => 'Avenue du Dr Kwamé N’Krumah — Ouagadougou'],
];
?>

<section class="page-hero">
  <div class="container py-4 py-lg-5">
    <nav aria-label="Fil d’Ariane">
      <ol class="breadcrumb mb-3" style="--bs-breadcrumb-divider: '›';">
        <li class="breadcrumb-item"><a class="text-white-75 text-decoration-none" href="<?= url('/') ?>">Accueil</a></li>
        <li class="breadcrumb-item active text-white-75" aria-current="page">Médiathèque</li>
      </ol>
    </nav>
    <div class="pill mb-2"><i class="bi bi-images"></i> Galerie officielle</div>
    <h1 class="display-6 fw-bold mb-2">Médiathèque</h1>
    <p class="lead text-white-75 mb-0">Revivez en images les cérémonies et temps forts de La Rue des Étoiles. Cliquez sur une photo pour l’agrandir.</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-lg-4">
      <?php foreach ($gallery as $item): ?>
        <div class="col">
          <button
            class="card media-thumb border-0 shadow-soft w-100 text-start p-0"
            type="button"
            data-bs-toggle="modal"
            data-bs-target="#mediaModal"
            data-img="<?= asset($item['src']) ?>"
            data-title="<?= e($item['title']) ?>"
          >
            <img src="<?= asset($item['src']) ?>" alt="<?= e($item['title']) ?>" loading="lazy">
            <div class="p-3">
              <div class="small fw-bold text-dark"><?= e($item['title']) ?></div>
            </div>
          </button>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="modal fade js-image-modal" id="mediaModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content border-0">
      <div class="modal-header">
        <h5 class="modal-title fw-bold js-modal-title">Photo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body p-0">
        <img src="" alt="" class="w-100 js-modal-img">
      </div>
    </div>
  </div>
</div>
