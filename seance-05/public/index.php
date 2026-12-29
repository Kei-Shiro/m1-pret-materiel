<?php
// Seul fichier PHP exposé : il charge l'application et confie la requête au routeur
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

use App\Core\Request;
use App\Core\Router;

$routeur = new Router(require RACINE . '/config/routes.php');
$routeur->repartir(new Request());
