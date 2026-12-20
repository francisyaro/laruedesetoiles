<!doctype html>
<html lang="fr">
<?php require APP_PATH . '/views/partials/head.php'; ?>
<body>
<a class="skip-link" href="#main-content">Aller au contenu principal</a>

<?php require APP_PATH . '/views/partials/header.php'; ?>

<main id="main-content">
  <?php require $viewFile; ?>
</main>

<?php require APP_PATH . '/views/partials/footer.php'; ?>

</body>
</html>
