<?php
// Mise en page commune. Variables reçues de afficher() : $titre, $chemin, $contenu (HTML déjà produit par la vue)
// et $confirmation (texte ou null).
$navigation = [
    '/equipements'   => 'Inventaire',
    '/prets/nouveau' => 'Emprunter',
    '/prets/retards' => 'Retards',
];
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
  <header>
    <nav class="navbar navbar-expand-sm bg-body-tertiary border-bottom">
      <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation"
                aria-controls="navigation" aria-expanded="false" aria-label="Afficher la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigation">
          <ul class="navbar-nav me-auto">
            <?php foreach ($navigation as $lien => $libelle): ?>
              <?php $actif = $chemin === $lien || str_starts_with($chemin, $lien . '/'); ?>
              <li class="nav-item"><a class="nav-link<?= $actif ? ' active' : '' ?>"<?= $actif ? ' aria-current="page"' : '' ?> href="<?= e(url($lien)) ?>"><?= e($libelle) ?></a></li>
            <?php endforeach; ?>
          </ul>
          <button class="btn btn-outline-secondary btn-sm" type="button" id="bascule-theme">Mode sombre</button>
        </div>
      </div>
    </nav>
  </header>

  <?php if ($confirmation !== null): ?>
    <div class="container pt-4">
      <div class="alert alert-success mb-0" role="status"><?= e($confirmation) ?></div>
    </div>
  <?php endif; ?>

<?= $contenu ?>
  <footer class="mt-auto border-top bg-body-tertiary">
    <p class="container py-3 mb-0 text-center small text-body-secondary">© 2026 ITUniversity · Service de prêt</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= e(url('/js/theme.js')) ?>"></script>
</body>
</html>
