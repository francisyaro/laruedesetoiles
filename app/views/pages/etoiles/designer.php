<section class="page-hero">
  <div class="container py-4 py-lg-5">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3" style="--bs-breadcrumb-divider: '›';">
        <li class="breadcrumb-item"><a class="text-white-75 text-decoration-none" href="<?= url('/') ?>">Accueil</a></li>
        <li class="breadcrumb-item"><a class="text-white-75 text-decoration-none" href="<?= url('etoiles') ?>">Étoiles</a></li>
        <li class="breadcrumb-item active text-white-75" aria-current="page">Désigner une Étoile</li>
      </ol>
    </nav>

    <div class="row g-4 align-items-center">
      <div class="col-lg-8">
        <div class="pill mb-2"><i class="bi bi-star-fill"></i> La Rue des Étoiles</div>
        <h1 class="display-6 fw-bold mb-3">Désigner une Étoile</h1>
        <p class="lead text-white-75 mb-0">
          Propositions & cooptation — un processus encadré pour garantir l’objectivité et l’excellence.
        </p>
      </div>
      <div class="col-lg-4">
        <div class="card border-0 shadow-soft overflow-hidden text-dark">
          <div class="p-4 bg-white">
            <div class="fw-bold mb-1"><i class="bi bi-shield-check me-1 text-danger"></i> Principe clé</div>
            <div class="text-secondary">
              Seules des personnalités dont le mérite est reconnu par la communauté nationale et/ou internationale peuvent être proposées.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4">

      <!-- Colonne principale -->
      <div class="col-lg-8">

        <article class="card border-0 shadow-soft p-4 p-lg-5">
          <h2 class="h4 fw-bold mb-3">Désigner une Étoile</h2>

          <p>
            Il est précisé à l’article 12 du règlement que la désignation des noms des personnalités à la Rue des Stars
            peut se faire aussi bien sur proposition que par cooptation.
          </p>

          <p class="mb-4">
            Au regard de cette disposition, le Comité scientifique doit inclure dans sa démarche pour le compte des domaines
            d’excellence concernés :
          </p>

          <div class="row g-3">
            <div class="col-md-6">
              <div class="info-tile">
                <div class="icon"><i class="bi bi-building"></i></div>
                <div>
                  <div class="fw-bold">Autorités & communauté</div>
                  <div class="text-secondary small">Propositions des autorités administratives et de la communauté.</div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="info-tile">
                <div class="icon"><i class="bi bi-diagram-3"></i></div>
                <div>
                  <div class="fw-bold">Organisations socio-professionnelles</div>
                  <div class="text-secondary small">Et organisations syndicales.</div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="info-tile">
                <div class="icon"><i class="bi bi-people"></i></div>
                <div>
                  <div class="fw-bold">Société civile</div>
                  <div class="text-secondary small">Propositions des organisations de la société civile.</div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="info-tile">
                <div class="icon"><i class="bi bi-chat-left-text"></i></div>
                <div>
                  <div class="fw-bold">Consultation de tiers</div>
                  <div class="text-secondary small">Avis et vérifications complémentaires.</div>
                </div>
              </div>
            </div>
            <div class="col-md-12">
              <div class="info-tile">
                <div class="icon"><i class="bi bi-person-check"></i></div>
                <div>
                  <div class="fw-bold">Cooptation <em>intuitu personae</em></div>
                  <div class="text-secondary small">Désignation au regard d’une reconnaissance avérée.</div>
                </div>
              </div>
            </div>
          </div>

          <hr class="my-4">

          <h3 class="h5 fw-bold mb-3">Objectivité & conditions</h3>
          <p>
            Afin de garantir l’objectivité dans le mode de désignation, seules d’illustres personnalités physiques ou morales
            dont le mérite est reconnu par la communauté nationale et/ou internationale seront proposées pour la Rue des Stars.
          </p>

          <p>
            Pour ce faire, des fiches d’identification/proposition de noms des personnalités seront établies par le Comité scientifique
            dès la première session.
          </p>

          <div class="alert alert-warning border-0 mt-4">
            <div class="d-flex gap-3">
              <div class="fs-4"><i class="bi bi-exclamation-triangle"></i></div>
              <div>
                <div class="fw-bold mb-1">Consentement préalable</div>
                <div>
                  Toute inscription de nom sur la liste des proposés à la Rue des Stars doit requérir le consentement préalable
                  de la personne ou de la famille, exception faite des noms passés dans la mémoire collective en tant que patrimoine
                  national, africain ou de la diaspora.
                </div>
              </div>
            </div>
          </div>
        </article>

        <!-- Formulaire de proposition -->
        <section class="card border-0 shadow-soft p-4 p-lg-5 mt-4">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <h2 class="h4 fw-bold mb-0">Proposer une Étoile</h2>
            <span class="badge text-bg-light border">Pré-dossier</span>
          </div>

          <p class="text-secondary">
            Ce formulaire permet de préparer les informations essentielles à transmettre au Comité scientifique de l’Académie des SOTIGUI.
          </p>

          <div id="nominationFeedback" class="alert alert-success d-none" role="status"></div>

          <form id="nominationForm" class="row g-3" novalidate>
            <div class="col-md-6">
              <label for="nomPersonnalite" class="form-label fw-bold">Nom &amp; Prénom de la personnalité</label>
              <input id="nomPersonnalite" name="nom" type="text" class="form-control" placeholder="Ex : Pr. Joseph Ki-Zerbo" required>
            </div>

            <div class="col-md-6">
              <label for="nomCategorie" class="form-label fw-bold">Catégorie (domaine d’excellence)</label>
              <select id="nomCategorie" name="categorie" class="form-select" required>
                <option value="" selected disabled>Choisir…</option>
                <option>Sciences &amp; savoirs endogènes</option>
                <option>Sports &amp; loisirs</option>
                <option>Art &amp; culture</option>
                <option>Défense &amp; sécurité</option>
                <option>Citoyenneté &amp; panafricanisme</option>
              </select>
            </div>

            <div class="col-md-6">
              <label for="nomType" class="form-label fw-bold">Type de proposition</label>
              <select id="nomType" name="type" class="form-select" required>
                <option value="" selected disabled>Choisir…</option>
                <option>Autorités administratives / Communauté</option>
                <option>Organisation socio-professionnelle / Syndicale</option>
                <option>Organisation de la société civile</option>
                <option>Consultation de tiers</option>
                <option>Cooptation intuitu personae</option>
              </select>
            </div>

            <div class="col-md-6">
              <label for="nomContact" class="form-label fw-bold">Votre contact (email ou téléphone)</label>
              <input id="nomContact" name="contact" type="text" class="form-control" placeholder="Ex : +226 … / email@domaine.com" required>
            </div>

            <div class="col-12">
              <label for="nomMotivation" class="form-label fw-bold">Motivation / Résumé du mérite</label>
              <textarea id="nomMotivation" name="motivation" class="form-control" rows="5" placeholder="Décrivez l’exploit, la contribution, l’impact…" required></textarea>
              <div class="form-text">Ajoutez des éléments factuels : dates, lieux, œuvres, distinctions, résultats.</div>
            </div>

            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="consent" required>
                <label class="form-check-label" for="consent">
                  Je confirme avoir le consentement préalable de la personne ou de la famille (si applicable).
                </label>
              </div>
            </div>

            <div class="col-12 d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-brand text-white fw-bold">
                Préparer et transmettre la proposition <i class="bi bi-send ms-1"></i>
              </button>
              <a href="<?= url('etoiles/reglement') ?>" class="btn btn-outline-dark fw-bold">
                Lire le règlement <i class="bi bi-arrow-right-short"></i>
              </a>
            </div>
          </form>
        </section>

        <script>
          document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('nominationForm');
            const feedback = document.getElementById('nominationFeedback');
            if (!form || !feedback) return;

            form.addEventListener('submit', function (e) {
              e.preventDefault();
              if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
              }
              const nom = document.getElementById('nomPersonnalite').value.trim();
              const cat = document.getElementById('nomCategorie').value;
              const type = document.getElementById('nomType').value;
              const contact = document.getElementById('nomContact').value.trim();
              const motivation = document.getElementById('nomMotivation').value.trim();

              const subject = encodeURIComponent('Proposition d’Étoile — ' + nom);
              const body = encodeURIComponent(
                'Nom de la personnalité : ' + nom + '\n' +
                'Domaine d’excellence : ' + cat + '\n' +
                'Type de proposition : ' + type + '\n' +
                'Contact du proposant : ' + contact + '\n\n' +
                'Motivation :\n' + motivation
              );

              feedback.classList.remove('d-none');
              feedback.innerHTML =
                '<strong>Pré-dossier prêt pour « ' + nom.replace(/</g, '&lt;') + ' » !</strong><br>' +
                'Vous pouvez le transmettre directement au secrétariat de l’Académie des SOTIGUI par email ou par téléphone au <strong>(+226) 68 14 34 34</strong>.' +
                '<div class="mt-2"><a class="btn btn-sm btn-success fw-bold" href="mailto:contact@laruedesetoiles.com?subject=' + subject + '&body=' + body + '"><i class="bi bi-envelope me-1"></i> Ouvrir dans ma messagerie</a></div>';
              feedback.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
          });
        </script>

      </div>

      <!-- Colonne latérale -->
      <div class="col-lg-4">
        <div class="card border-0 shadow-soft p-4 sticky-lg-top" style="top: 96px;">
          <div class="pill mb-2"><i class="bi bi-list-check"></i> À retenir</div>

          <ul class="list-unstyled mb-3">
            <li class="d-flex gap-2 mb-2">
              <i class="bi bi-check-circle text-success"></i>
              <span>Proposition ou cooptation (article 12).</span>
            </li>
            <li class="d-flex gap-2 mb-2">
              <i class="bi bi-check-circle text-success"></i>
              <span>Documentation des profils (CV, preuves, appréciations).</span>
            </li>
            <li class="d-flex gap-2 mb-2">
              <i class="bi bi-check-circle text-success"></i>
              <span>Validation finale avec l’Académie des SOTIGUI.</span>
            </li>
            <li class="d-flex gap-2">
              <i class="bi bi-shield-lock text-success"></i>
              <span>Consentement préalable requis (sauf patrimoine collectif).</span>
            </li>
          </ul>

          <hr class="my-4">

          <div class="d-grid gap-2">
            <a class="btn btn-outline-dark fw-bold" href="<?= url('etoiles') ?>">Liste des Étoiles</a>
            <a class="btn btn-outline-dark fw-bold" href="<?= url('a-propos/comite-scientifique') ?>">Comité Scientifique</a>
            <a class="btn btn-brand text-white fw-bold" href="<?= url('contact') ?>">Nous contacter</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>