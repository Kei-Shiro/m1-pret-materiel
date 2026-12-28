<?php
namespace App\Models;

use App\Core\Database;
use DateTime;
use Throwable;

class Pret
{
    private const DUREE_MAX = 14;

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Historique d'un équipement, du prêt le plus récent au plus ancien
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    // Prêts non rendus dont la date prévue est dépassée, du plus ancien au plus récent
    public static function enRetard(): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT prets.*, reference, designation,
                    CAST(julianday(:jour) - julianday(date_retour_prevue) AS INTEGER) AS jours_retard
             FROM prets
             JOIN equipements ON equipements.id = prets.equipement_id
             WHERE date_retour_effective IS NULL AND date_retour_prevue < :jour
             ORDER BY date_retour_prevue'
        );
        $stmt->execute([':jour' => date('Y-m-d')]);
        return $stmt->fetchAll();
    }

    // Contrôle la saisie et renvoie la liste des erreurs, vide si tout est correct
    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }

        $sortieOk = self::dateValide($valeurs['date_sortie']);
        $retourOk = self::dateValide($valeurs['date_retour']);
        if (!$sortieOk) {
            $erreurs[] = 'La date de sortie est obligatoire.';
        }
        if (!$retourOk) {
            $erreurs[] = 'La date de retour prévue est obligatoire.';
        }
        // Au format AAAA-MM-JJ, l'ordre alphabétique est aussi l'ordre des dates
        if ($sortieOk && $retourOk && $valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la sortie.';
        } elseif ($sortieOk && $retourOk && self::duree($valeurs['date_sortie'], $valeurs['date_retour']) > self::DUREE_MAX) {
            $erreurs[] = 'Un prêt ne peut pas dépasser ' . self::DUREE_MAX . ' jours.';
        }

        if (!Equipement::estDisponible($valeurs['equipement'])) {
            $erreurs[] = 'Choisissez un équipement disponible.';
        }

        return $erreurs;
    }

    // Renvoie false si l'équipement n'est plus disponible. Les deux requêtes réussissent ensemble, ou aucune.
    public static function enregistrer(array $valeurs): bool
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            // La condition sur l'état évite deux prêts si deux personnes valident en même temps
            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'");
            $stmt->execute([':id' => $valeurs['equipement']]);
            if ($stmt->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement, :emprunteur, :email, :sortie, :retour, :remarques)'
            );
            $stmt->execute([
                ':equipement' => $valeurs['equipement'],
                ':emprunteur' => $valeurs['emprunteur'],
                ':email'      => $valeurs['email'],
                ':sortie'     => $valeurs['date_sortie'],
                ':retour'     => $valeurs['date_retour'],
                ':remarques'  => $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
            ]);

            $pdo->commit();
            return true;
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    // Renvoie false si le prêt n'existe pas ou s'il est déjà rendu
    public static function rendre(int $id): bool
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'UPDATE prets SET date_retour_effective = :jour WHERE id = :id AND date_retour_effective IS NULL'
            );
            $stmt->execute([':jour' => date('Y-m-d'), ':id' => $id]);
            if ($stmt->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Disponible'
                 WHERE id = (SELECT equipement_id FROM prets WHERE id = :id)"
            );
            $stmt->execute([':id' => $id]);

            $pdo->commit();
            return true;
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    // Nombre de jours entre deux dates valides
    private static function duree(string $debut, string $fin): int
    {
        return (new DateTime($debut))->diff(new DateTime($fin))->days;
    }

    // Vérifie qu'une date existe vraiment, au format AAAA-MM-JJ
    private static function dateValide(string $date): bool
    {
        $d = DateTime::createFromFormat('!Y-m-d', $date);
        return $d !== false && $d->format('Y-m-d') === $date;
    }
}
