<?php
declare(strict_types=1);

$slug = (string)($star['slug'] ?? ($slug ?? ''));
$name = star_str(v($star, 'identite.nom_complet', 'Étoile'));
$statut = star_str(v($star, 'identite.statut', ''));
$nationalite = star_str(v($star, 'nationalite', ''));
$edition = (int) v($star, 'edition', 1);

$famille = star_str(v($star, 'domaine_excellence.famille', ''));
$domaine = star_str(v($star, 'domaine_excellence.domaine', ''));
$nom_officiel = star_str(v($star, 'domaine_excellence.nom_officiel', ''));
$etendue_txt = star_str(v($star, 'domaine_excellence.etendue', []));

$naiss_date = star_str(v($star, 'dates.naissance.date', ''));
$naiss_annee = star_str(v($star, 'dates.naissance.annee', ''));
$naiss_lieu = star_str(v($star, 'dates.naissance.lieu', ''));
$naiss_pays = star_str(v($star, 'dates.naissance.pays', ''));

$deces_date = star_str(v($star, 'dates.deces.date', ''));
$deces_lieu = star_str(v($star, 'dates.deces.lieu', ''));

$resume = star_str(v($star, 'argumentaire.resume', ''));
$texte = star_str(v($star, 'argumentaire.texte', ''));

$qr_url = star_public_url($slug, $star);
$img_url = star_image_url($star, $slug);
$fallback_url = fallback_svg_data_uri($name, $slug);
?>

<section class="page-hero">
  <div class="container py-4 py-lg-5">
    <nav aria-label="Fil d’Ariane">
      <ol class="breadcrumb mb-3" style="--bs-breadcrumb-divider: '›';">
        <li class="breadcrumb-item"><a class="text-white-75 text-decoration-none" href="<?= url('/') ?>">Accueil</a></li>
        <li class="breadcrumb-item"><a class="text-white-75 text-decoration-none" href="<?= url('etoiles') ?>">Étoiles</a></li>
        <li class="breadcrumb-item active text-white-75" aria-current="page"><?= e($name) ?></li>
      </ol>
    </nav>

    <div class="row g-4 align-items-center">
      <div class="col-lg-7">
        <div class="d-flex flex-wrap gap-2 mb-2">
          <div class="pill"><i class="bi bi-star-fill"></i> Fiche Étoile</div>
          <div class="pill"><i class="bi bi-award"></i> <?= $edition ?>e édition</div>
        </div>
        <h1 class="display-6 fw-bold mb-2"><?= e($name) ?></h1>

        <?php if ($statut !== ''): ?>
          <div class="text-white-75 mb-3"><?= e($statut) ?></div>
        <?php endif; ?>

        <div class="d-flex flex-wrap gap-2">
          <?php if ($famille !== ''): ?><span class="badge text-bg-light"><?= e($famille) ?></span><?php endif; ?>
          <?php if ($domaine !== ''): ?><span class="badge text-bg-light"><?= e($domaine) ?></span><?php endif; ?>
          <?php if ($etendue_txt !== ''): ?><span class="badge text-bg-light"><?= e($etendue_txt) ?></span><?php endif; ?>
        </div>

        <?php if ($resume !== ''): ?>
          <p class="lead text-white-75 mt-3 mb-0"><?= e($resume) ?></p>
        <?php endif; ?>

        <div class="d-flex flex-wrap gap-2 mt-4">
          <a class="btn btn-light fw-bold" href="<?= url('etoiles') ?>">
            <i class="bi bi-arrow-left me-1"></i> Retour à la liste
          </a>
          <button class="btn btn-outline-light fw-bold" type="button" id="copyLinkBtn" data-copy="<?= e($qr_url) ?>">
            Copier le lien QR <i class="bi bi-clipboard ms-1"></i>
          </button>
        </div>

        <div class="small text-white-75 mt-3">
          Lien officiel (QR) : <span class="text-break"><?= e($qr_url) ?></span>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card shadow-soft border-0 overflow-hidden star-cover">
          <img
            src="<?= $img_url ?>"
            class="img-fluid"
            alt="<?= e($name) ?>"
            onerror="this.onerror=null;this.src='<?= $fallback_url ?>';">
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <article class="card border-0 shadow-soft p-4 p-lg-5">
          <h2 class="h4 fw-bold mb-3">Présentation</h2>
          <?php if ($texte !== ''): ?>
            <p class="mb-0" style="white-space: pre-line; line-height: 1.75;"><?= e($texte) ?></p>
          <?php else: ?>
            <p class="text-secondary mb-0">Biographie en cours d’enrichissement par le Comité scientifique.</p>
          <?php endif; ?>
        </article>
      </div>

      <div class="col-lg-4">
        <div class="card border-0 shadow-soft p-4 sticky-lg-top" style="top: 96px;">
          <div class="pill mb-3"><i class="bi bi-card-text"></i> Identification</div>

          <div class="info-row">
            <div class="label">Édition</div>
            <div class="value"><?= $edition ?>e édition</div>
          </div>

          <div class="info-row">
            <div class="label">Nationalité</div>
            <div class="value"><?= e($nationalite !== '' ? $nationalite : '—') ?></div>
          </div>

          <div class="info-row">
            <div class="label">Naissance</div>
            <div class="value">
              <?php
                $na = $naiss_date !== '' ? $naiss_date : $naiss_annee;
                $lp = trim(($naiss_lieu !== '' ? $naiss_lieu : '') . ($naiss_pays !== '' ? ($naiss_lieu !== '' ? ', ' : '') . $naiss_pays : ''));
                echo e(trim(($na !== '' ? $na : '—') . ($lp !== '' ? ' • ' . $lp : '')));
              ?>
            </div>
          </div>

          <div class="info-row">
            <div class="label">Décès</div>
            <div class="value">
              <?php
                if ($deces_date !== '') {
                  echo e($deces_date . ($deces_lieu !== '' ? ' • ' . $deces_lieu : ''));
                } else {
                  echo '—';
                }
              ?>
            </div>
          </div>

          <hr class="my-4">

          <div class="fw-bold mb-2"><i class="bi bi-award me-1 text-danger"></i> Domaine d’excellence</div>
          <div class="text-secondary small">
            <?php if ($nom_officiel !== ''): ?><div><?= e($nom_officiel) ?></div><?php endif; ?>
            <?php if ($etendue_txt !== ''): ?><div class="mt-1">Étendue : <?= e($etendue_txt) ?></div><?php endif; ?>
          </div>

          <hr class="my-4">

          <div class="fw-bold mb-2"><i class="bi bi-qr-code-scan me-1 text-danger"></i> Lien QR</div>
          <div class="text-break small text-secondary mb-3"><?= e($qr_url) ?></div>
          <div class="d-grid gap-2">
            <button class="btn btn-brand text-white fw-bold btn-sm js-copy" type="button" data-copy="<?= e($qr_url) ?>">
              Copier le lien QR <i class="bi bi-clipboard ms-1"></i>
            </button>
            <a class="btn btn-outline-dark fw-bold btn-sm" href="<?= url('etoiles') ?>">
              Explorer toutes les Étoiles
            </a>
          </div>
        </div>
      </div>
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
