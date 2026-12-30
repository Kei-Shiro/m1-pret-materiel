  <main class="container py-4">
    <div class="alert alert-danger" role="alert">
      <h1 class="h5">Erreur <?= (int) $code ?></h1>
      <p class="mb-0"><?= e($message) ?></p>
    </div>
    <a class="btn btn-outline-primary" href="<?= e(url('/')) ?>">Retour à l'accueil</a>
  </main>
