<?php
require __DIR__ . '/inc/db.php';

// Lit un champ texte du formulaire, sans les espaces autour
function champ(string $nom): string
{
    $valeur = $_POST[$nom] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

// Vérifie qu'une date existe vraiment, au format AAAA-MM-JJ
function dateValide(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

$pdo = connecter();
$erreurs = [];
$saisie = [
    'emprunteur'  => '',
    'email'       => '',
    'equipement'  => (int) ($_GET['equipement'] ?? 0),
    'date_sortie' => '',
    'date_retour' => '',
    'remarques'   => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($saisie) as $nom) {
        $saisie[$nom] = champ($nom);
    }
    $saisie['equipement'] = (int) $saisie['equipement'];

    // 1. Validation
    if ($saisie['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (filter_var($saisie['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    $sortieOk = dateValide($saisie['date_sortie']);
    $retourOk = dateValide($saisie['date_retour']);
    if (!$sortieOk) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!$retourOk) {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    // Au format AAAA-MM-JJ, l'ordre alphabétique est aussi l'ordre des dates
    if ($sortieOk && $retourOk && $saisie['date_retour'] < $saisie['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la sortie.';
    }

    $requete = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $requete->execute([$saisie['equipement']]);
    if ((int) $requete->fetchColumn() === 0) {
        $erreurs[] = 'Choisissez un équipement disponible.';
    }

    // 2. Enregistrement : les deux requêtes réussissent ensemble, ou aucune
    if ($erreurs === []) {
        $pdo->beginTransaction();
        try {
            // La condition sur l'état évite deux prêts si deux personnes valident en même temps
            $requete = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $requete->execute([$saisie['equipement']]);

            if ($requete->rowCount() === 1) {
                $requete = $pdo->prepare(
                    'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                     VALUES (:equipement, :emprunteur, :email, :sortie, :retour, :remarques)'
                );
                $requete->execute([
                    'equipement' => $saisie['equipement'],
                    'emprunteur' => $saisie['emprunteur'],
                    'email'      => $saisie['email'],
                    'sortie'     => $saisie['date_sortie'],
                    'retour'     => $saisie['date_retour'],
                    'remarques'  => $saisie['remarques'] === '' ? null : $saisie['remarques'],
                ]);
                $pdo->commit();

                // 3. Redirection : F5 recharge la page affichée, pas l'envoi du formulaire
                header('Location: detail.php?id=' . $saisie['equipement']);
                exit;
            }

            $pdo->rollBack();
            $erreurs[] = "Cet équipement vient d'être prêté à quelqu'un d'autre.";
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }
}

// Lue après le traitement, pour que la liste corresponde à l'état actuel de la base
$disponibles = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY designation")->fetchAll();
?>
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

        <form action="formulaire.php" method="post" class="card card-body shadow-sm">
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

  <footer class="mt-auto border-top bg-body-tertiary">
    <p class="container py-3 mb-0 text-center small text-body-secondary">© 2026 ITUniversity · Service de prêt</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
