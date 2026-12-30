<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    // GET /prets/nouveau
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'emprunteur'  => '',
            'email'       => '',
            'equipement'  => (int) texte(Flight::request()->query->equipement),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques'   => '',
        ]);
    }

    // GET /prets/retards
    public function retards(): void
    {
        afficher('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    // POST /prets/nouveau
    public function enregistrer(): void
    {
        $donnees = Flight::request()->data;
        $saisie = [
            'emprunteur'  => texte($donnees->emprunteur),
            'email'       => texte($donnees->email),
            'equipement'  => (int) texte($donnees->equipement),
            'date_sortie' => texte($donnees->date_sortie),
            'date_retour' => texte($donnees->date_retour),
            'remarques'   => texte($donnees->remarques),
        ];

        $erreurs = Pret::valider($saisie);
        if ($erreurs === [] && !Pret::enregistrer($saisie)) {
            $erreurs[] = "Cet équipement vient d'être prêté à quelqu'un d'autre.";
        }
        if ($erreurs !== []) {
            Flight::response()->status(422);
            $this->afficherFormulaire($saisie, $erreurs);
            return;
        }

        annoncer('Prêt enregistré.');
        Flight::redirect(url('/equipements/' . $saisie['equipement']));
    }

    // POST /prets/@id/retour : Flight transmet l'identifiant sous forme de texte
    public function retour(string $id): void
    {
        $id = (int) $id;
        $pret = Pret::trouver($id);
        if ($pret === false) {
            erreur(404, "Ce prêt n'existe pas.");
        }
        if (!Pret::rendre($id)) {
            erreur(409, 'Ce prêt a déjà été rendu.');
        }

        annoncer('Retour enregistré.');
        Flight::redirect(url('/equipements/' . $pret['equipement_id']));
    }

    // Affiche le formulaire de prêt, vide ou avec la saisie refusée
    private function afficherFormulaire(array $saisie, array $erreurs = []): void
    {
        afficher(
            'formulaire',
            ['saisie' => $saisie, 'erreurs' => $erreurs, 'disponibles' => Equipement::disponibles()],
            'Emprunter'
        );
    }
}
