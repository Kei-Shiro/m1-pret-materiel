<?php
const RACINE = __DIR__ . '/..';
const NOM_APPLICATION = 'Prêt de matériel';
const JOURNAL_ERREURS = RACINE . '/data/erreurs.log';

// Les tests définissent DB_FILE avant d'inclure ce fichier, pour ne pas toucher à la vraie base
if (!defined('DB_FILE')) {
    define('DB_FILE', RACINE . '/data/pret.sqlite');
}

date_default_timezone_set('Indian/Antananarivo');
