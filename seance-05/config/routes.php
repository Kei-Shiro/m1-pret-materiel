<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;

// @id:[0-9]+ nomme le paramètre « id » et n'accepte que des chiffres
Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);

Flight::map('notFound', function (): void {
    erreur(404, 'Page introuvable.');
});
