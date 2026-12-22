<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Emprunter | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="formulaire.php">Emprunter</a></li>
          </ul>
          <button class="btn btn-outline-secondary btn-sm" type="button" id="bascule-theme">Mode sombre</button>
        </div>
      </div>
    </nav>
  </header>

  <main class="container py-4">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <h1 class="h2 mb-1">Emprunter un équipement</h1>
        <p class="text-body-secondary mb-4">Seuls les équipements disponibles apparaissent dans la liste.</p>

        <form action="#" method="post" class="card card-body shadow-sm">
          <div class="mb-3">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" id="emprunteur" name="emprunteur" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" id="email" name="email" class="form-control" aria-describedby="aide-email" required>
            <div id="aide-email" class="form-text">De préférence votre adresse universitaire.</div>
          </div>

          <div class="mb-3">
            <label for="equipement" class="form-label">Équipement</label>
            <select id="equipement" name="equipement" class="form-select" required>
              <option value="">Sélectionnez un équipement</option>
              <option value="VP-001">Vidéoprojecteur (VP-001)</option>
              <option value="CAS-004">Casque audio (CAS-004)</option>
            </select>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="date_sortie" class="form-label">Date de sortie</label>
              <input type="date" id="date_sortie" name="date_sortie" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="date_retour" class="form-label">Retour prévu</label>
              <input type="date" id="date_retour" name="date_retour" class="form-control" required>
            </div>
          </div>

          <div class="mb-4">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea id="remarques" name="remarques" rows="3" class="form-control"
                      placeholder="État constaté, accessoires fournis…"></textarea>
          </div>

          <div class="d-grid d-sm-block">
            <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
          </div>
        </form>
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
