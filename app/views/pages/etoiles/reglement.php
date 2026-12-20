<section class="page-hero">
  <div class="container py-4 py-lg-5">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3" style="--bs-breadcrumb-divider: '›';">
        <li class="breadcrumb-item"><a class="text-white-75 text-decoration-none" href="<?= url('/') ?>">Accueil</a></li>
        <li class="breadcrumb-item"><a class="text-white-75 text-decoration-none" href="<?= url('etoiles') ?>">Étoiles</a></li>
        <li class="breadcrumb-item active text-white-75" aria-current="page">Règlement</li>
      </ol>
    </nav>

    <div class="row g-4 align-items-center">
      <div class="col-lg-7">
        <div class="pill mb-2"><i class="bi bi-journal-text"></i> Document officiel</div>
        <h1 class="display-6 fw-bold mb-3">Règlement de la Rue des Stars</h1>
        <p class="lead text-white-75 mb-4">
          Principes, objectifs, organisation et fonctionnement de la Rue des Stars (Avenue Dr Kwamé N’Krumah).
        </p>

        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-brand text-white fw-bold btn-lg" href="#lecture">
            Lire le règlement <i class="bi bi-arrow-down-short"></i>
          </a>
          <a class="btn btn-outline-light fw-bold btn-lg" href="<?= url('etoiles/designer-une-etoile') ?>">
            Désigner une Étoile <i class="bi bi-star-fill ms-1"></i>
          </a>
        </div>

        <div class="text-white-75 small mt-3">
          Cliquez sur une page ci-dessous pour l’agrandir en plein écran.
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card shadow-soft border-0 overflow-hidden reg-cover">
          <img src="<?= asset('img/reglement/page-1.jpg') ?>" class="img-fluid" alt="Couverture — Règlement de la Rue des Stars">
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5" id="lecture">
  <div class="container">
    <div class="row g-4">

      <!-- Colonne contenu -->
      <div class="col-lg-8">

        <!-- Sommaire -->
        <div class="card border-0 shadow-soft p-4 p-lg-5 mb-4">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h2 class="h4 fw-bold mb-0">Sommaire</h2>
            <span class="badge text-bg-light">Lecture rapide</span>
          </div>

          <div class="row g-3 mt-2">
            <div class="col-md-6">
              <a class="toc-link" href="#titre-1"><i class="bi bi-bookmark-star me-2"></i> Titre I — Création, contexte et justification</a>
            </div>
            <div class="col-md-6">
              <a class="toc-link" href="#titre-2"><i class="bi bi-bullseye me-2"></i> Titre II — Objectifs</a>
            </div>
            <div class="col-md-6">
              <a class="toc-link" href="#titre-3"><i class="bi bi-diagram-3 me-2"></i> Titre III — Organisation & fonctionnement</a>
            </div>
            <div class="col-md-6">
              <a class="toc-link" href="#titre-4"><i class="bi bi-shield-check me-2"></i> Titre IV — Dispositions finales</a>
            </div>
          </div>
        </div>

        <!-- Lecture structurée (accordéons) -->
        <article class="card border-0 shadow-soft p-4 p-lg-5">
          <h2 class="h4 fw-bold mb-2">Version structurée</h2>
          <p class="text-secondary mb-4">
            Cette section présente le règlement de façon lisible (UX). La version “scannée” officielle est disponible juste après.
          </p>

          <div class="accordion" id="regAccordion">

            <!-- TITRE I -->
            <div class="accordion-item" id="titre-1">
              <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#c1">
                  Titre I — Création, contexte et justification
                </button>
              </h2>
              <div id="c1" class="accordion-collapse collapse show" data-bs-parent="#regAccordion">
                <div class="accordion-body">
                  <ul class="list-check mb-0">
                    <li><strong>Objet :</strong> déterminer et fixer les règles d’institution, d’organisation et de fonctionnement de la Rue des Stars.</li>
                    <li><strong>Création :</strong> la Rue des Stars est instituée pour honorer les talents burkinabè.</li>
                    <li><strong>Lieu :</strong> Avenue du Dr Kwamé N’Krumah à Ouagadougou.</li>
                    <li><strong>Justification :</strong> valorisation, mémoire, commémoration et dynamisation touristique/économique.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- TITRE II -->
            <div class="accordion-item" id="titre-2">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c2">
                  Titre II — Objectifs
                </button>
              </h2>
              <div id="c2" class="accordion-collapse collapse" data-bs-parent="#regAccordion">
                <div class="accordion-body">
                  <ul class="list-check mb-0">
                    <li><strong>Symbolisation :</strong> chaque stèle/étoile rappelle un mérite et contribue à la mémoire collective.</li>
                    <li><strong>Promotion de l’excellence :</strong> fierté, créativité, identité, rayonnement.</li>
                    <li><strong>Attractivité :</strong> renforcer l’attrait touristique et l’impact économique local.</li>
                    <li><strong>Transmission :</strong> inspirer les générations présentes et futures.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- TITRE III -->
            <div class="accordion-item" id="titre-3">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c3">
                  Titre III — Organisation & fonctionnement de la Rue des Stars
                </button>
              </h2>
              <div id="c3" class="accordion-collapse collapse" data-bs-parent="#regAccordion">
                <div class="accordion-body">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <div class="reg-mini-card">
                        <div class="fw-bold mb-1"><i class="bi bi-layers me-1"></i> Catégorisation</div>
                        <div class="text-secondary small">
                          5 familles : sciences/savoirs, sports/loisirs, arts/culture, défense/sécurité, citoyenneté/panafricanisme.
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="reg-mini-card">
                        <div class="fw-bold mb-1"><i class="bi bi-calendar-event me-1"></i> Périodicité</div>
                        <div class="text-secondary small">
                          La Rue des Stars est un évènement annuel.
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="reg-mini-card">
                        <div class="fw-bold mb-1"><i class="bi bi-award me-1"></i> Hommage</div>
                        <div class="text-secondary small">
                          Étoiles à titre vivant et à titre posthume.
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="reg-mini-card">
                        <div class="fw-bold mb-1"><i class="bi bi-people me-1"></i> Comité scientifique</div>
                        <div class="text-secondary small">
                          11 personnes (1 président + 10 membres), mandat 3 ans non renouvelable, 3 sessions.
                        </div>
                      </div>
                    </div>
                    <div class="col-12">
                      <div class="alert alert-light border mt-2 mb-0">
                        <div class="fw-bold mb-1"><i class="bi bi-qr-code-scan me-1"></i> Implantation des étoiles</div>
                        <div class="text-secondary">
                          Une étoile incrustée dans une stèle, avec code QR, identité, domaine… implantation de manière aléatoire sur l’avenue.
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- TITRE IV -->
            <div class="accordion-item" id="titre-4">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c4">
                  Titre IV — Dispositions finales
                </button>
              </h2>
              <div id="c4" class="accordion-collapse collapse" data-bs-parent="#regAccordion">
                <div class="accordion-body">
                  <ul class="list-check mb-0">
                    <li>À titre exceptionnel, des non nationaux peuvent bénéficier d’étoiles en raison d’une prouesse unique (validation requise).</li>
                    <li>Le Président de l’Académie des SOTIGUI est compétent pour trancher les litiges d’interprétation du règlement.</li>
                    <li>La voie privilégiée : règlement à l’amiable.</li>
                  </ul>
                </div>
              </div>
            </div>

          </div>
        </article>

        <!-- Galerie pages scannées -->
        <section class="mt-4">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <h2 class="h4 fw-bold mb-0">Version officielle (scannée)</h2>
            <span class="text-secondary">Clique pour agrandir</span>
          </div>

          <div class="row g-3">
            <?php
              $pages = [
                ['src' => 'img/reglement/page-1.jpg', 'label' => 'Couverture'],
                ['src' => 'img/reglement/page-2.jpg', 'label' => 'Page 2'],
                ['src' => 'img/reglement/page-3.jpg', 'label' => 'Page 3'],
                ['src' => 'img/reglement/page-4.jpg', 'label' => 'Contact / Fin'],
              ];
            ?>

            <?php foreach ($pages as $p): ?>
              <div class="col-6 col-lg-3">
                <button
                  class="card border-0 shadow-soft reg-thumb w-100 text-start p-0"
                  type="button"
                  data-bs-toggle="modal"
                  data-bs-target="#regModal"
                  data-img="<?= asset($p['src']) ?>"
                  data-title="<?= htmlspecialchars($p['label'], ENT_QUOTES) ?>"
                >
                  <img class="w-100" src="<?= asset($p['src']) ?>" alt="<?= htmlspecialchars($p['label'], ENT_QUOTES) ?>">
                  <div class="p-2 small text-secondary"><?= htmlspecialchars($p['label']) ?></div>
                </button>
              </div>
            <?php endforeach; ?>
          </div>
        </section>

      </div>

      <!-- Colonne latérale -->
      <div class="col-lg-4">
        <div class="card border-0 shadow-soft p-4 sticky-lg-top" style="top: 96px;">
          <div class="pill mb-2"><i class="bi bi-lightning-charge"></i> Actions rapides</div>

          <div class="d-grid gap-2">
            <a class="btn btn-brand text-white fw-bold" href="<?= url('etoiles/designer-une-etoile') ?>">
              Désigner une Étoile <i class="bi bi-arrow-right-short"></i>
            </a>
            <a class="btn btn-outline-dark fw-bold" href="<?= url('a-propos/comite-scientifique') ?>">
              Voir le Comité Scientifique
            </a>
            <a class="btn btn-outline-dark fw-bold" href="<?= url('etoiles') ?>">
              Liste des Étoiles
            </a>
          </div>

          <hr class="my-4">

          <div class="fw-bold mb-2"><i class="bi bi-telephone me-1"></i> Contact</div>
          <div class="text-secondary">
            Académie des SOTIGUI<br>
            <a class="fw-bold text-decoration-none text-dark" href="tel:+22668143434">(+226) 68 14 34 34</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Modal visionneuse -->
<div class="modal fade js-image-modal" id="regModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content border-0">
      <div class="modal-header">
        <h5 class="modal-title fw-bold js-modal-title" id="regModalTitle">Page</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body p-0">
        <img id="regModalImg" src="" alt="" class="w-100 js-modal-img">
      </div>
    </div>
  </div>
</div>
