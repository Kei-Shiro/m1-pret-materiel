<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    // GET /prets/nouveau
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'emprunteur'  => '',
            'email'       => '',
            'equipement'  => (int) $this->requete->get('equipement'),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques'   => '',
        ]);
    }

    // GET /prets/retards
    public function retards(): void
    {
        $this->vue('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    // POST /prets/nouveau
    public function enregistrer(): void
    {
        $saisie = [
            'emprunteur'  => $this->requete->post('emprunteur'),
            'email'       => $this->requete->post('email'),
            'equipement'  => (int) $this->requete->post('equipement'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour'),
            'remarques'   => $this->requete->post('remarques'),
        ];

        $erreurs = Pret::valider($saisie);
        if ($erreurs === [] && !Pret::enregistrer($saisie)) {
            $erreurs[] = "Cet équipement vient d'être prêté à quelqu'un d'autre.";
        }
        if ($erreurs !== []) {
            http_response_code(422);
            $this->afficherFormulaire($saisie, $erreurs);
            return;
        }

        $this->annoncer('Prêt enregistré.');
        $this->rediriger('/equipements/' . $saisie['equipement']);
    }

    // POST /prets/{id}/retour
    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if ($pret === false) {
            $this->erreur(404, "Ce prêt n'existe pas.");
        }
        if (!Pret::rendre($id)) {
            $this->erreur(409, 'Ce prêt a déjà été rendu.');
        }

        $this->annoncer('Retour enregistré.');
        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }

    // Affiche le formulaire de prêt, vide ou avec la saisie refusée
    private function afficherFormulaire(array $saisie, array $erreurs = []): void
    {
        $this->vue(
            'formulaire',
            ['saisie' => $saisie, 'erreurs' => $erreurs, 'disponibles' => Equipement::disponibles()],
            'Emprunter'
        );
    }
}
