<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    // GET /equipements
    public function liste(): void
    {
        $q = $this->requete->get('q');
        $this->vue('liste', ['q' => $q, 'equipements' => Equipement::tous($q)], 'Inventaire');
    }

    // GET /equipements/{id}
    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            $this->erreur(404, 'Aucun équipement ne correspond à cette adresse.');
        }

        $this->vue(
            'detail',
            ['equipement' => $equipement, 'prets' => Pret::deEquipement($id)],
            $equipement['reference'] . ' · ' . $equipement['designation']
        );
    }
}
