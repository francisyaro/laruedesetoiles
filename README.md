# La Rue des Étoiles — Ouagadougou

Site officiel de **La Rue des Étoiles** (Avenue du Dr Kwamé N’Krumah, Ouagadougou), une initiative de l’**Académie des SOTIGUI** rendant hommage aux personnalités burkinabè et africaines d’exception.

## Architecture

- **Backend** : PHP 8+ (Front Controller `index.php`, routage `app/config/routes.php`, contrôleur `app/controllers/PageController.php`, helpers `app/helpers/stars.php`).
- **Données** : Base JSON (`data/etoiles.json`, 204 Étoiles réparties sur 2 éditions) via `app/data/etoiles_repo.php`.
- **Frontend** : Bootstrap 5 + Bootstrap Icons hébergés localement (`assets/vendor/`), styles dédiés (`assets/css/styles.css`) et scripts (`assets/js/app.js`).
- **Déploiement** : Compatible Apache/WAMP (`.htaccess`) et Vercel Serverless PHP (`vercel.json` + `api/index.php`).

## Routes principales

- `/` — Accueil (slider, chiffres clés, Étoiles à la une, 5 familles d’excellence)
- `/etoiles` — Répertoire complet avec recherche, filtres par édition & famille, tri et copie des liens QR
- `/etoiles/{slug}` — Fiche détaillée d’une Étoile
- `/work` et `/work/{slug}` — Archives de la 1re édition (rétrocompatibilité QR codes)
- `/etoiles/export-csv` — Export CSV UTF-8 des liens QR
- `/etoiles/designer-une-etoile` — Procédure et formulaire de proposition d’Étoile
- `/etoiles/reglement` — Règlement officiel structuré et pages scannées
- `/a-propos/historique`, `/a-propos/comite-scientifique`, `/a-propos/mot-du-president`
- `/actualites`, `/mediatheque`, `/boutique`, `/partenaires`, `/contact`
- `/sitemap.xml` & `/robots.txt`

## Lancer en local

### Avec WAMP / Apache
1. Placez le projet dans `C:\wamp\www\laruedesetoiles.com\`.
2. Activez `mod_rewrite` et ouvrez `http://localhost/laruedesetoiles.com/`.

### Avec le serveur PHP intégré
```bash
php -S localhost:8000 index.php
```

## Déploiement sur Vercel

Le projet inclut `vercel.json` (runtime `vercel-php@0.7.3`) et `api/index.php`. Connectez le dépôt GitHub `francisyaro/laruedesetoiles` sur Vercel ou exécutez `vercel --prod`.
