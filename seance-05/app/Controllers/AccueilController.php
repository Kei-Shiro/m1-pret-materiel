<?php
namespace App\Controllers;

class AccueilController
{
    // GET /
    public function index(): void
    {
        afficher('accueil', [], 'Accueil');
    }
}
