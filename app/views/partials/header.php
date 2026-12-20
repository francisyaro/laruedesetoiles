<header>
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top site-navbar" aria-label="Navigation principale">
    <div class="container py-2">
      <a class="navbar-brand d-flex align-items-center gap-2" href="<?= url('/') ?>">
        <img src="<?= asset('img/logo-Rue-des-Etoiles.png') ?>" alt="La Rue des Étoiles — Accueil">
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Ouvrir le menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">

          <li class="nav-item">
            <a class="nav-link <?= ($current_path === '/' ? 'active' : '') ?>" href="<?= url('/') ?>">Accueil</a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle <?= (str_starts_with($current_path, '/a-propos') ? 'active' : '') ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">À propos</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= url('a-propos/historique') ?>">Historique</a></li>
              <li><a class="dropdown-item" href="<?= url('a-propos/comite-scientifique') ?>">Comité Scientifique</a></li>
              <li><a class="dropdown-item" href="<?= url('a-propos/mot-du-president') ?>">Mot du Président de l’Académie des Sotigui</a></li>
            </ul>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle <?= (str_starts_with($current_path, '/etoiles') || str_starts_with($current_path, '/work') ? 'active' : '') ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Étoiles</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= url('etoiles') ?>">Liste des Étoiles (2e édition)</a></li>
              <li><a class="dropdown-item" href="<?= url('work') ?>">1re édition (Archives)</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= url('etoiles/designer-une-etoile') ?>">Désigner une Étoile</a></li>
              <li><a class="dropdown-item" href="<?= url('etoiles/reglement') ?>">Règlement officiel</a></li>
            </ul>
          </li>

          <li class="nav-item"><a class="nav-link <?= ($current_path === '/actualites' ? 'active' : '') ?>" href="<?= url('actualites') ?>">Actualités</a></li>
          <li class="nav-item"><a class="nav-link <?= ($current_path === '/mediatheque' ? 'active' : '') ?>" href="<?= url('mediatheque') ?>">Médiathèque</a></li>
          <li class="nav-item"><a class="nav-link <?= ($current_path === '/boutique' ? 'active' : '') ?>" href="<?= url('boutique') ?>">Boutique</a></li>
          <li class="nav-item"><a class="nav-link <?= ($current_path === '/partenaires' ? 'active' : '') ?>" href="<?= url('partenaires') ?>">Partenaires</a></li>
          <li class="nav-item"><a class="nav-link <?= ($current_path === '/contact' ? 'active' : '') ?>" href="<?= url('contact') ?>">Contact</a></li>

          <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
            <a class="btn btn-light btn-sm fw-bold" href="<?= url('etoiles') ?>">
              <i class="bi bi-search me-1"></i> Trouver une étoile
            </a>
          </li>

        </ul>
      </div>
    </div>
  </nav>
</header>
