<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

$titre = 'Inventaire';
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>
  <main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h2 mb-0">Inventaire</h1>
      <span class="text-body-secondary small"><?= count($equipements) ?> équipement(s)</span>
    </div>
    <table class="table table-striped table-hover align-middle">
      <thead>
        <tr>
          <th class="d-none d-sm-table-cell">Référence</th>
          <th>Désignation</th>
          <th>État</th>
          <th class="text-end">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td class="d-none d-sm-table-cell"><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td><span class="badge rounded-pill <?= couleurEtat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
            <td class="text-end"><a class="btn btn-outline-primary btn-sm" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
        <?php if ($equipements === []): ?>
          <tr><td colspan="4" class="text-center text-body-secondary">Aucun équipement</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
