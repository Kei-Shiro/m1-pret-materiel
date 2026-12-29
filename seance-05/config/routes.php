<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

// @id:[0-9]+ nomme le paramètre « id » et n'accepte que des chiffres
Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route('GET /prets/retards', [PretController::class, 'retards']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class, 'retour']);

Flight::map('notFound', function (): void {
    erreur(404, 'Page introuvable.');
});

// L'adresse existe, mais pas avec cette méthode
Flight::map('methodNotFound', function (flight\net\Route $route): void {
    Flight::response()->header('Allow', implode(', ', $route->methods));
    erreur(405, 'Méthode non autorisée pour cette adresse.');
});
