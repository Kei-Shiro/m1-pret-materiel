# Conception de la séance 4

Le code est réparti entre des modèles (données et règles), des contrôleurs (coordination) et des vues (HTML). L'arborescence, les méthodes `static` des modèles, la table des routes et la validation dans `Pret::valider()` sont imposées par le TP. Les choix ci-dessous ne le sont pas.

| Décision | Choix | Raison | Alternative écartée |
|---|---|---|---|
| Refus d'un modèle | `enregistrer()` et `rendre()` renvoient `true` ou `false` | Simple à lire et à tester, il n'y a que deux ou trois cas | Une exception par cas : plus précis, mais ajoute des classes et des `try/catch` |
| Arrêt après une erreur ou une redirection | `exit`, comme en séance 3 | Direct, et `index.php` reste celui du TP | Exception HTTP attrapée à un seul endroit : plus testable, mais ajoute de la logique au point d'entrée |
| Message de confirmation | Dans la classe de base `Controller` | Seuls les contrôleurs s'en servent, aucun fichier en plus | Classe `Session` : mieux séparée, mais hors de l'arborescence du TP |
| Défi | B, prêts en retard | Utile au service de prêt, traverse modèle, contrôleur et vue | A : un seul formulaire à valider ; C : pas encore d'API ; D : demande des objets, alors que les modèles sont `static` |
| CSRF | Pas de protection, limite connue | Le TP demande de conserver les comportements de la séance 3 | Jeton en session : plus sûr, mais change les vues et ajoute un refus 403 |

## Détails

- `false` ne dit pas pourquoi : pour un retour, le contrôleur cherche d'abord le prêt (404), puis `rendre()` refuse un prêt déjà rendu (409).
- La mise en page reçoit `$chemin` du contrôleur, car `chemin_courant()` est devenue `Request::chemin()`.
- `DB_FILE` n'est définie que si elle ne l'est pas déjà : les tests peuvent choisir une base temporaire.
- Un prêt de 14 jours est accepté, un prêt de 15 jours est refusé.
