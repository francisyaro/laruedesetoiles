<section class="page-hero">
  <div class="container py-4 py-lg-5">
    <nav aria-label="Fil d’Ariane">
      <ol class="breadcrumb mb-3" style="--bs-breadcrumb-divider: '›';">
        <li class="breadcrumb-item"><a class="text-white-75 text-decoration-none" href="<?= url('/') ?>">Accueil</a></li>
        <li class="breadcrumb-item active text-white-75" aria-current="page">Actualités</li>
      </ol>
    </nav>
    <div class="pill mb-2"><i class="bi bi-newspaper"></i> Vie de l’initiative</div>
    <h1 class="display-6 fw-bold mb-2">Actualités</h1>
    <p class="lead text-white-75 mb-0">Temps forts, cérémonies d’inauguration et annonces officielles de La Rue des Étoiles.</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <article class="card border-0 shadow-soft h-100 overflow-hidden" style="border-radius: 20px;">
          <img src="<?= asset('img/Rue-des-etoiles-Ministre.jpg') ?>" class="card-img-top" alt="Cérémonie officielle La Rue des Étoiles" style="aspect-ratio:16/10;object-fit:cover;" loading="lazy">
          <div class="card-body d-flex flex-column">
            <span class="badge text-bg-light border align-self-start mb-2">2e édition</span>
            <h2 class="h5 fw-bold">83 nouvelles Étoiles célébrées pour la 2e édition</h2>
            <p class="text-secondary small">
              Le répertoire officiel s’enrichit avec de nouvelles personnalités burkinabè, africaines et de la diaspora issues des 5 familles d’excellence.
            </p>
            <a class="btn btn-brand btn-sm text-white fw-bold mt-auto align-self-start" href="<?= url('etoiles') ?>">
              Découvrir la 2e édition <i class="bi bi-arrow-right-short"></i>
            </a>
          </div>
        </article>
      </div>

      <div class="col-md-6 col-lg-4">
        <article class="card border-0 shadow-soft h-100 overflow-hidden" style="border-radius: 20px;">
          <img src="<?= asset('img/Rue-des-etoiles-Designation1.jpg') ?>" class="card-img-top" alt="Travaux du Comité Scientifique" style="aspect-ratio:16/10;object-fit:cover;" loading="lazy">
          <div class="card-body d-flex flex-column">
            <span class="badge text-bg-light border align-self-start mb-2">Comité Scientifique</span>
            <h2 class="h5 fw-bold">Sessions de sélection et validation des dossiers</h2>
            <p class="text-secondary small">
              Les 11 membres du Comité scientifique examinent et documentent les propositions selon les critères du règlement officiel.
            </p>
            <a class="btn btn-outline-dark btn-sm fw-bold mt-auto align-self-start" href="<?= url('a-propos/comite-scientifique') ?>">
              Voir le Comité <i class="bi bi-arrow-right-short"></i>
            </a>
          </div>
        </article>
      </div>

      <div class="col-md-6 col-lg-4">
        <article class="card border-0 shadow-soft h-100 overflow-hidden" style="border-radius: 20px;">
          <img src="<?= asset('img/a-propos-laruedesstars-bg-1.jpg') ?>" class="card-img-top" alt="Avenue du Dr Kwamé N’Krumah" style="aspect-ratio:16/10;object-fit:cover;" loading="lazy">
          <div class="card-body d-flex flex-column">
            <span class="badge text-bg-light border align-self-start mb-2">Patrimoine</span>
            <h2 class="h5 fw-bold">Des QR codes sur chaque stèle de l’avenue</h2>
            <p class="text-secondary small">
              Visiteurs, chercheurs et touristes peuvent scanner chaque stèle sur l’avenue du Dr Kwamé N’Krumah pour consulter la fiche complète de l’Étoile.
            </p>
            <a class="btn btn-outline-dark btn-sm fw-bold mt-auto align-self-start" href="<?= url('etoiles/designer-une-etoile') ?>">
              Proposer une Étoile <i class="bi bi-arrow-right-short"></i>
            </a>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>
