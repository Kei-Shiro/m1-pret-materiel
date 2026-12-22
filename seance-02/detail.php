<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VP-001 · Vidéoprojecteur | Prêt de matériel</title>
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

    <article class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <h1 class="h5 mb-0">VP-001 · Vidéoprojecteur</h1>
        <span class="badge rounded-pill text-bg-success">Disponible</span>
      </div>
      <div class="card-body">
        <p class="card-text text-body-secondary">Salle B12 · acheté en 2023</p>
        <a class="btn btn-success" href="formulaire.php">Emprunter</a>
      </div>
    </article>

    <section>
      <h2 class="h5">Historique des prêts</h2>
      <ul class="list-group">
        <li class="list-group-item d-flex justify-content-between">
          <span>Randria</span><span class="text-body-secondary">18/11 → 20/11</span>
        </li>
        <li class="list-group-item d-flex justify-content-between">
          <span>Hery</span><span class="text-body-secondary">05/11 → 07/11</span>
        </li>
      </ul>
    </section>
  </main>

  <footer class="mt-auto border-top bg-body-tertiary">
    <p class="container py-3 mb-0 text-center small text-body-secondary">© 2026 ITUniversity · Service de prêt</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
