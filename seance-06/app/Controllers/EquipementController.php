<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    // GET /equipements
    public function liste(): void
    {
        $q = texte(Flight::request()->query->q);
        afficher('liste', ['q' => $q, 'equipements' => Equipement::tous($q)], 'Inventaire');
    }

    // GET /equipements/@id : Flight transmet l'identifiant sous forme de texte
    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            erreur(404, 'Aucun équipement ne correspond à cette adresse.');
        }

        afficher(
            'detail',
            ['equipement' => $equipement, 'prets' => Pret::deEquipement($id)],
            $equipement['reference'] . ' · ' . $equipement['designation']
        );
    }
}
