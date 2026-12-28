  <main class="container py-4">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <h1 class="h2 mb-1">Emprunter un équipement</h1>
        <p class="text-body-secondary mb-4">Seuls les équipements disponibles apparaissent dans la liste.</p>

        <?php if ($erreurs !== []): ?>
          <div class="alert alert-danger" role="alert">
            <p class="fw-bold mb-1">Le prêt n'a pas été enregistré :</p>
            <ul class="mb-0">
              <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="<?= e(url('/prets/nouveau')) ?>" method="post" class="card card-body shadow-sm">
          <div class="mb-3">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" id="emprunteur" name="emprunteur" class="form-control"
                   value="<?= e($saisie['emprunteur']) ?>" required>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" id="email" name="email" class="form-control" aria-describedby="aide-email"
                   value="<?= e($saisie['email']) ?>" required>
            <div id="aide-email" class="form-text">De préférence votre adresse universitaire.</div>
          </div>

          <div class="mb-3">
            <label for="equipement" class="form-label">Équipement</label>
            <select id="equipement" name="equipement" class="form-select" required>
              <option value="">Sélectionnez un équipement</option>
              <?php foreach ($disponibles as $eq): ?>
                <option value="<?= (int) $eq['id'] ?>"<?= (int) $eq['id'] === $saisie['equipement'] ? ' selected' : '' ?>><?= e($eq['designation']) ?> (<?= e($eq['reference']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="date_sortie" class="form-label">Date de sortie</label>
              <input type="date" id="date_sortie" name="date_sortie" class="form-control"
                     value="<?= e($saisie['date_sortie']) ?>" required>
            </div>
            <div class="col-md-6">
              <label for="date_retour" class="form-label">Retour prévu</label>
              <input type="date" id="date_retour" name="date_retour" class="form-control"
                     value="<?= e($saisie['date_retour']) ?>" required>
            </div>
          </div>

          <div class="mb-4">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea id="remarques" name="remarques" rows="3" class="form-control"
                      placeholder="État constaté, accessoires fournis…"><?= e($saisie['remarques']) ?></textarea>
          </div>

          <div class="d-grid d-sm-block">
            <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
          </div>
        </form>
      </div>
    </div>
  </main>
