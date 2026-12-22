<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inventaire | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="liste.php">Inventaire</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.php">Emprunter</a></li>
          </ul>
          <button class="btn btn-outline-secondary btn-sm" type="button" id="bascule-theme">Mode sombre</button>
        </div>
      </div>
    </nav>
  </header>

  <main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h2 mb-0">Inventaire</h1>
      <span class="text-body-secondary small">4 équipements</span>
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
          <tr>
            <td class="d-none d-sm-table-cell">VP-001</td>
            <td>Vidéoprojecteur</td>
            <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
            <td class="text-end"><a class="btn btn-outline-primary btn-sm" href="detail.php">Voir</a></td>
          </tr>
          <tr>
            <td class="d-none d-sm-table-cell">TAB-002</td>
            <td>Tablette graphique</td>
            <td><span class="badge rounded-pill text-bg-warning">Prêté</span></td>
            <td class="text-end"><a class="btn btn-outline-primary btn-sm" href="detail.php">Voir</a></td>
          </tr>
          <tr>
            <td class="d-none d-sm-table-cell">MIC-003</td>
            <td>Micro sans fil</td>
            <td><span class="badge rounded-pill text-bg-danger">En panne</span></td>
            <td class="text-end"><a class="btn btn-outline-primary btn-sm" href="detail.php">Voir</a></td>
          </tr>
          <tr>
            <td class="d-none d-sm-table-cell">CAS-004</td>
            <td>Casque audio</td>
            <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
            <td class="text-end"><a class="btn btn-outline-primary btn-sm" href="detail.php">Voir</a></td>
          </tr>
      </tbody>
    </table>
  </main>

  <footer class="mt-auto border-top bg-body-tertiary">
    <p class="container py-3 mb-0 text-center small text-body-secondary">© 2026 ITUniversity · Service de prêt</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
