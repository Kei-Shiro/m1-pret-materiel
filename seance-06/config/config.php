<?php
const RACINE = __DIR__ . '/..';
const NOM_APPLICATION = 'Prêt de matériel';

// Les tests définissent DB_FILE avant d'inclure ce fichier, pour ne pas toucher à la vraie base
if (!defined('DB_FILE')) {
    // Docker fournit ce chemin dans l'environnement ; sans Docker, la base reste dans data/
    define('DB_FILE', getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite');
}

date_default_timezone_set('Indian/Antananarivo');
