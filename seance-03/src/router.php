<?php
// Appelle l'action qui correspond à la requête, sinon répond 404 ou 405
function repartir(string $methode, string $chemin, array $routes): void
{
    $methodes_acceptees = [];

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $methodes_acceptees[] = $methode_route;

        if ($methode_route !== $methode) {
            continue;
        }

        // $trouve[0] contient le chemin entier : seules les parties capturées vont à l'action
        array_shift($trouve);
        $action(...array_map('intval', $trouve));
        return;
    }

    if ($methodes_acceptees !== []) {
        header('Allow: ' . implode(', ', $methodes_acceptees));
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}
