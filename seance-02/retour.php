<?php
require __DIR__ . '/inc/db.php';

date_default_timezone_set('Indian/Antananarivo');

// L'action modifie la base : elle n'accepte que POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée.');
}

$pdo = connecter();
$pretId = filter_input(INPUT_POST, 'pret_id', FILTER_VALIDATE_INT);

$requete = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ? AND date_retour_effective IS NULL');
$requete->execute([$pretId]);
$equipementId = $requete->fetchColumn();

if ($equipementId === false) {
    http_response_code(404);
    exit('Prêt introuvable ou déjà rendu.');
}

// Les deux modifications réussissent ensemble, ou aucune
$pdo->beginTransaction();
try {
    $requete = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
    $requete->execute([date('Y-m-d'), $pretId]);

    $requete = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
    $requete->execute([$equipementId]);

    $pdo->commit();
} catch (Throwable $exception) {
    $pdo->rollBack();
    throw $exception;
}

header('Location: detail.php?id=' . (int) $equipementId);
exit;
