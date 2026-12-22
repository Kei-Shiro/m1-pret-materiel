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

$page = '';
require __DIR__ . '/inc/header.php';
?>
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
                  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-warning-emphasis">Prêt en cours</small>
                    <form action="retour.php" method="post">
                      <input type="hidden" name="pret_id" value="<?= (int) $pret['id'] ?>">
                      <button type="submit" class="btn btn-outline-success btn-sm">Enregistrer le retour</button>
                    </form>
                  </div>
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
<?php require __DIR__ . '/inc/footer.php'; ?>
