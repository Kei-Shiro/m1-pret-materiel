  <main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h2 mb-0">Prêts en retard</h1>
      <span class="text-body-secondary small"><?= count($prets) ?> prêt(s)</span>
    </div>
    <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
      <thead>
        <tr>
          <th>Équipement</th>
          <th>Emprunteur</th>
          <th class="d-none d-sm-table-cell">Retour prévu</th>
          <th>Retard</th>
          <th class="text-end"><span class="visually-hidden">Action</span></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($prets as $pret): ?>
          <tr>
            <td><?= e($pret['designation']) ?> (<?= e($pret['reference']) ?>)</td>
            <td><?= e($pret['emprunteur']) ?></td>
            <td class="d-none d-sm-table-cell"><?= e($pret['date_retour_prevue']) ?></td>
            <td><span class="badge rounded-pill text-bg-danger"><?= (int) $pret['jours_retard'] ?> j</span></td>
            <td class="text-end"><a class="btn btn-outline-primary btn-sm" href="<?= e(url('/equipements/' . $pret['equipement_id'])) ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
        <?php if ($prets === []): ?>
          <tr><td colspan="5" class="text-center text-body-secondary">Aucun prêt en retard</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
  </main>
