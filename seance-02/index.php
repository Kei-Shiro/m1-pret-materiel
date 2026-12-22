<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Accueil | Prêt de matériel</title>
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

  <main class="container py-4 py-md-5">
    <div class="p-4 p-md-5 mb-4 bg-body-tertiary rounded-3">
      <h1 class="display-6">Prêt de matériel</h1>
      <p class="lead mb-0">Vidéoprojecteurs, micros, casques : vérifiez ce qui est libre avant de passer au bureau.</p>
    </div>
    <div class="row row-cols-1 row-cols-md-2 g-3">
      <div class="col">
        <section class="card h-100">
          <div class="card-body">
            <h2 class="h5 card-title">Inventaire</h2>
            <p class="card-text">L'état de chaque équipement : disponible, prêté ou en panne.</p>
            <a class="btn btn-outline-primary" href="liste.php">Consulter</a>
          </div>
        </section>
      </div>
      <div class="col">
        <section class="card h-100">
          <div class="card-body">
            <h2 class="h5 card-title">Emprunter</h2>
            <p class="card-text">Réservez un équipement disponible pour une date de sortie et de retour.</p>
            <a class="btn btn-primary" href="formulaire.php">Faire une demande</a>
          </div>
        </section>
      </div>
    </div>
  </main>

  <footer class="mt-auto border-top bg-body-tertiary">
    <p class="container py-3 mb-0 text-center small text-body-secondary">© 2026 ITUniversity · Service de prêt</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
