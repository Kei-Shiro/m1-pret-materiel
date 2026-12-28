<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

// Méthode HTTP, motif du chemin, [contrôleur, méthode à appeler]. \d+ n'accepte que des chiffres.
return [
    ['GET',  '#^/$#',                    [AccueilController::class, 'index']],
    ['GET',  '#^/equipements$#',         [EquipementController::class, 'liste']],
    ['GET',  '#^/equipements/(\d+)$#',   [EquipementController::class, 'detail']],
    ['GET',  '#^/prets/nouveau$#',       [PretController::class, 'formulaire']],
    ['GET',  '#^/prets/retards$#',       [PretController::class, 'retards']],
    ['POST', '#^/prets/nouveau$#',       [PretController::class, 'enregistrer']],
    ['POST', '#^/prets/(\d+)/retour$#',  [PretController::class, 'retour']],
];
