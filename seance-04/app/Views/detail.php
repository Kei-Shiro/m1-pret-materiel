  <main class="container py-4">
    <a class="btn btn-link px-0 mb-3" href="<?= e(url('/equipements')) ?>">← Retour à la liste</a>

    <article class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <h1 class="h5 mb-0"><?= e($titre) ?></h1>
        <span class="badge rounded-pill <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
      </div>
      <div class="card-body">
        <?php if ($equipement['etat'] === 'Disponible'): ?>
          <a class="btn btn-success" href="<?= e(url('/prets/nouveau?equipement=' . $equipement['id'])) ?>">Emprunter</a>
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
                  <form action="<?= e(url('/prets/' . $pret['id'] . '/retour')) ?>" method="post">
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
  </main>
