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

// Le journal des erreurs ne doit pas contenir les valeurs saisies par les usagers
ini_set('zend.exception_ignore_args', '1');

// Toute exception non attrapée : le détail va dans le journal, le visiteur voit une page 500 sans détail
Flight::map('error', function (Throwable $exception): void {
    journaliser($exception);

    vider_tampons();

    try {
        erreur(500, "Une erreur est survenue. Réessayez plus tard ou prévenez le service de prêt.");
    } catch (Throwable $seconde) {
        // La page d'erreur elle-même ne s'affiche pas : il reste un texte simple
        journaliser($seconde);
        vider_tampons();
        Flight::halt(500, 'Une erreur est survenue.');
    }
});

require RACINE . '/config/routes.php';

Flight::start();
