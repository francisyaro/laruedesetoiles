<footer class="pt-5 pb-4 site-footer mt-5">
  <div class="container">
    <div class="row g-4 align-items-start">
      <div class="col-md-5">
        <div class="fw-bold fs-5">La Rue des Étoiles</div>
        <div class="text-white-75 mt-1">Avenue du Dr Kwamé N’Krumah • Ouagadougou, Burkina Faso</div>
        <div class="text-white-75 small mt-2">Une initiative de l’Académie des SOTIGUI — Célébrons nos Étoiles.</div>
        <div class="mt-3 small text-white-75">© <?= date('Y') ?> La Rue des Étoiles — Tous droits réservés</div>
      </div>

      <div class="col-md-4">
        <div class="fw-bold mb-2">Navigation</div>
        <div class="d-flex flex-column gap-1 small">
          <a href="<?= url('etoiles') ?>">Liste des Étoiles</a>
          <a href="<?= url('work') ?>">1re édition</a>
          <a href="<?= url('etoiles/designer-une-etoile') ?>">Désigner une Étoile</a>
          <a href="<?= url('etoiles/reglement') ?>">Règlement officiel</a>
          <a href="<?= url('a-propos/comite-scientifique') ?>">Comité Scientifique</a>
        </div>
      </div>

      <div class="col-md-3 text-md-end">
        <div class="fw-bold mb-2">Liens utiles</div>
        <div class="d-flex flex-column gap-1 small align-items-md-end">
          <a href="<?= url('actualites') ?>">Actualités</a>
          <a href="<?= url('mediatheque') ?>">Médiathèque</a>
          <a href="<?= url('partenaires') ?>">Partenaires</a>
          <a href="<?= url('contact') ?>">Contact</a>
        </div>
        <div class="small text-white-75 mt-3">
          <i class="bi bi-telephone me-1"></i> (+226) 68 14 34 34
        </div>
      </div>
    </div>
  </div>
</footer>

<script src="<?= asset('vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('js/app.js') ?>"></script>
