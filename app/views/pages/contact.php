<section class="page-hero">
  <div class="container py-4 py-lg-5">
    <nav aria-label="Fil d’Ariane">
      <ol class="breadcrumb mb-3" style="--bs-breadcrumb-divider: '›';">
        <li class="breadcrumb-item"><a class="text-white-75 text-decoration-none" href="<?= url('/') ?>">Accueil</a></li>
        <li class="breadcrumb-item active text-white-75" aria-current="page">Contact</li>
      </ol>
    </nav>
    <div class="pill mb-2"><i class="bi bi-envelope"></i> Secrétariat officiel</div>
    <h1 class="display-6 fw-bold mb-2">Contact</h1>
    <p class="lead text-white-75 mb-0">Écrivez à l’équipe de La Rue des Étoiles et de l’Académie des SOTIGUI à Ouagadougou.</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="card border-0 shadow-soft p-4 p-lg-5">
          <h2 class="h4 fw-bold mb-3">Envoyer un message</h2>
          <div id="contactFeedback" class="alert alert-success d-none" role="status"></div>

          <form id="contactForm" class="row g-3" novalidate>
            <div class="col-md-6">
              <label for="contactName" class="form-label fw-bold">Nom complet</label>
              <input id="contactName" type="text" class="form-control" placeholder="Votre nom" required>
            </div>
            <div class="col-md-6">
              <label for="contactEmail" class="form-label fw-bold">Adresse email</label>
              <input id="contactEmail" type="email" class="form-control" placeholder="vous@exemple.com" required>
            </div>
            <div class="col-12">
              <label for="contactSubject" class="form-label fw-bold">Objet</label>
              <input id="contactSubject" type="text" class="form-control" placeholder="Partenariat, presse, renseignement…" required>
            </div>
            <div class="col-12">
              <label for="contactMessage" class="form-label fw-bold">Message</label>
              <textarea id="contactMessage" class="form-control" rows="5" placeholder="Votre message…" required></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-brand text-white fw-bold">
                Préparer l’envoi <i class="bi bi-send ms-1"></i>
              </button>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card border-0 shadow-soft p-4 p-lg-5 h-100">
          <div class="pill mb-3"><i class="bi bi-geo-alt"></i> Coordonnées</div>
          <h2 class="h5 fw-bold mb-3">Académie des SOTIGUI</h2>

          <div class="d-flex flex-column gap-3">
            <div class="info-tile">
              <div class="icon"><i class="bi bi-geo-alt-fill"></i></div>
              <div>
                <div class="fw-bold">Adresse</div>
                <div class="text-secondary small">Avenue du Dr Kwamé N’Krumah, Ouagadougou, Burkina Faso</div>
              </div>
            </div>

            <div class="info-tile">
              <div class="icon"><i class="bi bi-telephone-fill"></i></div>
              <div>
                <div class="fw-bold">Téléphone</div>
                <div class="text-secondary small">
                  <a class="text-decoration-none text-dark fw-semibold" href="tel:+22668143434">(+226) 68 14 34 34</a>
                </div>
              </div>
            </div>

            <div class="info-tile">
              <div class="icon"><i class="bi bi-envelope-fill"></i></div>
              <div>
                <div class="fw-bold">Email</div>
                <div class="text-secondary small">
                  <a class="text-decoration-none text-dark fw-semibold" href="mailto:contact@laruedesetoiles.com">contact@laruedesetoiles.com</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('contactForm');
    const fb = document.getElementById('contactFeedback');
    if (!form || !fb) return;

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
      }
      const name = document.getElementById('contactName').value.trim();
      const email = document.getElementById('contactEmail').value.trim();
      const subject = document.getElementById('contactSubject').value.trim();
      const msg = document.getElementById('contactMessage').value.trim();

      const mailto = 'mailto:contact@laruedesetoiles.com?subject=' + encodeURIComponent(subject) +
        '&body=' + encodeURIComponent('De : ' + name + ' (' + email + ')\n\n' + msg);

      fb.classList.remove('d-none');
      fb.innerHTML = '<strong>Message prêt à être envoyé.</strong> ' +
        '<a class="btn btn-sm btn-success fw-bold ms-2" href="' + mailto + '"><i class="bi bi-envelope me-1"></i> Ouvrir ma messagerie</a>';
    });
  });
</script>
