<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    // Appelle le contrôleur qui correspond à la requête, sinon répond 404 ou 405
    public function repartir(Request $requete): void
    {
        $methodesAcceptees = [];

        foreach ($this->routes as [$methode, $motif, [$classe, $action]]) {
            if (preg_match($motif, $requete->chemin(), $trouve) !== 1) {
                continue;
            }
            $methodesAcceptees[] = $methode;

            if ($methode !== $requete->methode()) {
                continue;
            }

            // $trouve[0] contient le chemin entier : seules les parties capturées vont au contrôleur
            array_shift($trouve);
            $controleur = new $classe($requete);
            $controleur->$action(...array_map('intval', $trouve));
            return;
        }

        $controleur = new Controller($requete);
        if ($methodesAcceptees !== []) {
            header('Allow: ' . implode(', ', $methodesAcceptees));
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controleur->erreur(404, 'Page introuvable.');
    }
}
