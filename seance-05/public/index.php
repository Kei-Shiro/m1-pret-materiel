<?php
// Seul fichier PHP exposé : il charge l'application, règle Flight et lui confie la requête
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');

// Comme en séance 4 : /Equipements n'est pas /equipements
Flight::set('flight.case_sensitive', true);

// Sinon, un simple lien avec ?_method=POST pourrait enregistrer un retour
Flight::set('flight.allow_method_override', false);

require RACINE . '/config/routes.php';

Flight::start();
