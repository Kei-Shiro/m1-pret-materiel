<?php
// GET /
function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

// GET /equipements
function action_liste(): void
{
    $q = $_GET['q'] ?? '';
    $q = is_string($q) ? trim($q) : '';

    $requete = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $requete->execute(['%' . $q . '%']);

    vue('liste', ['q' => $q, 'equipements' => $requete->fetchAll()], 'Inventaire');
}

// GET /equipements/{id}
function action_detail(int $id): void
{
    $requete = connecter()->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();

    if ($equipement === false) {
        erreur(404, 'Aucun équipement ne correspond à cette adresse.');
    }

    $requete = connecter()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);

    vue(
        'detail',
        ['equipement' => $equipement, 'prets' => $requete->fetchAll()],
        $equipement['reference'] . ' · ' . $equipement['designation']
    );
}

// GET /prets/nouveau
function action_formulaire(): void
{
    afficher_formulaire([
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => (int) filter_input(INPUT_GET, 'equipement', FILTER_VALIDATE_INT),
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ], []);
}

// POST /prets/nouveau
function action_enregistrer(): void
{
    $saisie = [
        'emprunteur'  => champ('emprunteur'),
        'email'       => champ('email'),
        'equipement'  => (int) champ('equipement'),
        'date_sortie' => champ('date_sortie'),
        'date_retour' => champ('date_retour'),
        'remarques'   => champ('remarques'),
    ];
    $pdo = connecter();
    $erreurs = valider_pret($saisie);

    $requete = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $requete->execute([$saisie['equipement']]);
    if ((int) $requete->fetchColumn() === 0) {
        $erreurs[] = 'Choisissez un équipement disponible.';
    }

    if ($erreurs !== []) {
        http_response_code(422);
        afficher_formulaire($saisie, $erreurs);
        return;
    }

    // Les deux requêtes réussissent ensemble, ou aucune
    $pdo->beginTransaction();
    try {
        // La condition sur l'état évite deux prêts si deux personnes valident en même temps
        $requete = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
        $requete->execute([$saisie['equipement']]);
        $reserve = $requete->rowCount() === 1;

        if ($reserve) {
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
        }
        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }

    if (!$reserve) {
        http_response_code(422);
        afficher_formulaire($saisie, ["Cet équipement vient d'être prêté à quelqu'un d'autre."]);
        return;
    }

    annoncer('Prêt enregistré.');
    rediriger('/equipements/' . $saisie['equipement']);
}

// POST /prets/{id}/retour
function action_retour(int $id): void
{
    $pdo = connecter();
    $requete = $pdo->prepare('SELECT equipement_id, date_retour_effective FROM prets WHERE id = ?');
    $requete->execute([$id]);
    $pret = $requete->fetch();

    if ($pret === false) {
        erreur(404, "Ce prêt n'existe pas.");
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt a déjà été rendu.');
    }

    $pdo->beginTransaction();
    try {
        $requete = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
        $requete->execute([date('Y-m-d'), $id]);

        $requete = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $requete->execute([$pret['equipement_id']]);

        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }

    annoncer('Retour enregistré.');
    rediriger('/equipements/' . $pret['equipement_id']);
}

// Affiche le formulaire de prêt, vide ou avec la saisie refusée
function afficher_formulaire(array $saisie, array $erreurs): void
{
    $disponibles = connecter()
        ->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY designation")
        ->fetchAll();

    vue('formulaire', ['saisie' => $saisie, 'erreurs' => $erreurs, 'disponibles' => $disponibles], 'Emprunter');
}

// Contrôle la saisie et renvoie la liste des erreurs, vide si tout est correct
function valider_pret(array $saisie): array
{
    $erreurs = [];

    if ($saisie['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (filter_var($saisie['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    $sortie_ok = date_valide($saisie['date_sortie']);
    $retour_ok = date_valide($saisie['date_retour']);
    if (!$sortie_ok) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!$retour_ok) {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    // Au format AAAA-MM-JJ, l'ordre alphabétique est aussi l'ordre des dates
    if ($sortie_ok && $retour_ok && $saisie['date_retour'] < $saisie['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la sortie.';
    }

    return $erreurs;
}

// Lit un champ texte du formulaire, sans les espaces autour
function champ(string $nom): string
{
    $valeur = $_POST[$nom] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

// Vérifie qu'une date existe vraiment, au format AAAA-MM-JJ
function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}
