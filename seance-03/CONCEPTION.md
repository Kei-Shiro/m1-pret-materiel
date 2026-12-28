# Conception de la séance 3

Toutes les requêtes passent par `public/index.php`, qui choisit une action grâce à une table de routes. L'arborescence, les six routes, `vue()`, `url()` et `erreur()` sont imposés par le TP. Les choix ci-dessous ne le sont pas.

| Décision | Choix | Raison | Alternative écartée |
|---|---|---|---|
| Contenu de `actions.php` | Le SQL reste dans les actions, la validation est dans `valider_pret()` | L'action reste lisible et la validation se déplacera facilement en séance 4 | SQL dans un fichier à part : plus propre, mais anticipe la séance 4 |
| Arrêt après une erreur | `erreur()` affiche la page puis fait `exit` | Direct, et `index.php` reste sans logique | Exception attrapée dans `index.php` : plus souple et plus testable, mais ajoute de la logique au point d'entrée |
| Prêt déjà rendu | 409, et 404 seulement si le prêt n'existe pas | Le prêt existe, c'est son état qui empêche l'action | 404 dans les deux cas, comme en séance 2 : inexact |
| Adresse `/index.php` | 404 | Aucune route ne correspond, une page n'a qu'une adresse | Redirection 301 vers `/` : cas particulier à coder |
| Défi | B, message de confirmation | Utile à l'usager, introduit les sessions PHP | A : routeur à réécrire ; C : écriture après un `exit` à gérer ; D : exige une autre commande de lancement |
| CSRF | Pas de protection, limite connue | Le TP ne la demande pas | Jeton en session : plus sûr, mais alourdit la séance |

## Détails

- `url()` produit des adresses depuis la racine : l'application n'est pas prévue pour un sous-dossier.
- Un formulaire refusé répond 422, une réponse 405 indique les méthodes acceptées dans l'en-tête `Allow`.
- Après un POST réussi, la redirection est en 303 : le navigateur poursuit en GET.
- La session n'est ouverte que si elle sert : un visiteur qui consulte ne reçoit pas de cookie.
