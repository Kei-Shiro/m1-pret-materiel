<?php
// Partie commune du haut de page. Chaque page définit avant l'inclusion :
//   $titre : titre de l'onglet
//   $page  : lien actif de la navigation ('liste', 'formulaire' ou '')
$titre = $titre ?? 'Accueil';
$page = $page ?? '';
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
  <header>
    <nav class="navbar navbar-expand-sm bg-body-tertiary border-bottom">
      <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation"
                aria-controls="navigation" aria-expanded="false" aria-label="Afficher la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigation">
          <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link<?= $page === 'liste' ? ' active' : '' ?>"<?= $page === 'liste' ? ' aria-current="page"' : '' ?> href="liste.php">Inventaire</a></li>
            <li class="nav-item"><a class="nav-link<?= $page === 'formulaire' ? ' active' : '' ?>"<?= $page === 'formulaire' ? ' aria-current="page"' : '' ?> href="formulaire.php">Emprunter</a></li>
          </ul>
          <button class="btn btn-outline-secondary btn-sm" type="button" id="bascule-theme">Mode sombre</button>
        </div>
      </div>
    </nav>
  </header>

