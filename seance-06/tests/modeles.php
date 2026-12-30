<?php
// Teste les modèles sans navigateur, sur une base temporaire : php tests/modeles.php
define('DB_FILE', tempnam(sys_get_temp_dir(), 'pret'));

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    if (!$condition) {
        $echecs++;
    }
    echo ($condition ? 'OK     ' : 'ÉCHEC  ') . $message . "\n";
}

Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

// Données de départ : 1 et 3 disponibles, 2 prêté, 4 en panne
$valide = [
    'emprunteur'  => 'Koto',
    'email'       => 'koto@example.com',
    'equipement'  => 3,
    'date_sortie' => '2026-12-01',
    'date_retour' => '2026-12-05',
    'remarques'   => '',
];

verifier(array_column(Equipement::tous(), 'reference') === ['CA-007', 'PC-014', 'RP-003', 'VP-001'], 'tous : les quatre équipements, triés par référence');
verifier(array_column(Equipement::tous('caméra'), 'reference') === ['CA-007'], 'tous : la recherche filtre par désignation');
verifier(Equipement::tous("' OR 1=1 --") === [], 'tous : une injection SQL ne renvoie rien');
verifier(Equipement::trouver(3)['reference'] === 'RP-003', 'trouver : identifiant existant');
verifier(Equipement::trouver(999) === false, 'trouver : identifiant inexistant');
verifier(array_column(Equipement::disponibles(), 'id') === [3, 1], 'disponibles : seulement les équipements disponibles');
verifier(Equipement::decompte() === ['Disponible' => 2, 'En panne' => 1, 'Prêté' => 1], 'decompte : nombre par état');

verifier(Pret::valider($valide) === [], 'valider : cas valide');
verifier(Pret::valider(['email' => 'koto'] + $valide) === ["L'adresse e-mail n'est pas valide."], 'valider : e-mail invalide');
verifier(Pret::valider(['equipement' => 2] + $valide) === ['Choisissez un équipement disponible.'], 'valider : équipement déjà prêté');
verifier(Pret::valider(['date_retour' => '2026-11-30'] + $valide) === ['Le retour prévu ne peut pas être antérieur à la sortie.'], 'valider : retour avant la sortie');
verifier(Pret::valider(['date_retour' => '2026-12-15'] + $valide) === [], 'valider : prêt de 14 jours accepté');
verifier(Pret::valider(['date_retour' => '2026-12-16'] + $valide) === ['Un prêt ne peut pas dépasser 14 jours.'], 'valider : prêt de 15 jours refusé');

verifier(Pret::enregistrer($valide), 'enregistrer : prêt accepté');
verifier(Equipement::trouver(3)['etat'] === 'Prêté', "enregistrer : l'équipement passe à « Prêté »");
verifier(!Pret::enregistrer($valide) && count(Pret::deEquipement(3)) === 1, 'enregistrer : second prêt refusé, rien ajouté');

$pret = Pret::deEquipement(3)[0];
verifier(Pret::rendre($pret['id']), 'rendre : retour accepté');
verifier(Equipement::estDisponible(3), "rendre : l'équipement redevient « Disponible »");
verifier(!Pret::rendre($pret['id']), 'rendre : second retour refusé');
verifier(!Pret::rendre(999), 'rendre : prêt inexistant refusé');

// Dates relatives à aujourd'hui, pour que le résultat ne dépende pas du jour où les tests sont lancés
function pret_prevu(int $equipement, string $retour, array $valide): void
{
    Pret::enregistrer(['equipement' => $equipement, 'date_retour' => date('Y-m-d', strtotime($retour))] + $valide);
}
Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));
Database::connexion()->exec('DELETE FROM prets');
pret_prevu(1, '-3 days', $valide);
pret_prevu(3, 'today', $valide);
$retards = Pret::enRetard();
verifier(array_column($retards, 'reference') === ['VP-001'], "enRetard : un retour prévu aujourd'hui n'est pas en retard");
verifier($retards[0]['jours_retard'] === 3, 'enRetard : nombre de jours de retard');
Pret::rendre($retards[0]['id']);
verifier(Pret::enRetard() === [], 'enRetard : un prêt rendu disparaît');

Database::fermer();
unlink(DB_FILE);

echo $echecs === 0 ? "Tout est réussi.\n" : "$echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);
