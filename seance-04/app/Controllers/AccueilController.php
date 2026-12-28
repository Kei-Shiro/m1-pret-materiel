<?php
namespace App\Controllers;

use App\Core\Controller;

class AccueilController extends Controller
{
    // GET /
    public function index(): void
    {
        $this->vue('accueil', [], 'Accueil');
    }
}
