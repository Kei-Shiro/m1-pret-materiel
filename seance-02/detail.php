<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

// false si l'id est absent ou n'est pas un entier positif
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$equipement = false;
$prets = [];

if ($id) {
    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();
}

if ($equipement === false) {
    http_response_code(404);
    $titre = 'Équipement introuvable';
} else {
    $titre = $equipement['reference'] . ' · ' . $equipement['designation'];

    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);
    $prets = $requete->fetchAll();
}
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
            <li class="nav-item"><a class="nav-link" href="liste.php">Inventaire</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.php">Emprunter</a></li>
          </ul>
          <button class="btn btn-outline-secondary btn-sm" type="button" id="bascule-theme">Mode sombre</button>
        </div>
      </div>
    </nav>
  </header>

  <main class="container py-4">
    <a class="btn btn-link px-0 mb-3" href="liste.php">← Retour à la liste</a>

    <?php if ($equipement === false): ?>
      <div class="alert alert-danger" role="alert">
        <h1 class="h5">Équipement introuvable</h1>
        <p class="mb-0">Aucun équipement ne correspond à cette adresse.</p>
      </div>
    <?php else: ?>
      <article class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-2">
          <h1 class="h5 mb-0"><?= e($titre) ?></h1>
          <span class="badge rounded-pill <?= couleurEtat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
        </div>
        <div class="card-body">
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-success" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
          <?php else: ?>
            <p class="card-text text-body-secondary">Cet équipement ne peut pas être emprunté pour le moment.</p>
          <?php endif; ?>
        </div>
      </article>

      <section>
        <h2 class="h5">Historique des prêts</h2>
        <?php if ($prets === []): ?>
          <p class="text-body-secondary">Aucun prêt enregistré.</p>
        <?php else: ?>
          <ul class="list-group">
            <?php foreach ($prets as $pret): ?>
              <li class="list-group-item">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                  <span><?= e($pret['emprunteur']) ?></span>
                  <span class="text-body-secondary"><?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?></span>
                </div>
                <?php if ($pret['date_retour_effective'] !== null): ?>
                  <small class="text-body-secondary">Rendu le <?= e($pret['date_retour_effective']) ?></small>
                <?php else: ?>
                  <small class="text-warning-emphasis">Prêt en cours</small>
                <?php endif; ?>
                <?php if ($pret['remarques'] !== null): ?>
                  <small class="d-block text-body-secondary"><?= e($pret['remarques']) ?></small>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
    <?php endif; ?>
  </main>

  <footer class="mt-auto border-top bg-body-tertiary">
    <p class="container py-3 mb-0 text-center small text-body-secondary">© 2026 ITUniversity · Service de prêt</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
