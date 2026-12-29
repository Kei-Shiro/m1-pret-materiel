# Conception de la séance 5

Flight remplace le routeur, la requête et la classe de base `Controller`. Composer remplace le chargeur automatique. Les appels `Flight::...`, les contrôleurs sans héritage, les fonctions `afficher()` et `erreur()` et les modèles inchangés sont imposés par le TP. Les choix ci-dessous ne le sont pas.

| Décision | Choix | Raison | Alternative écartée |
|---|---|---|---|
| Arrêt après une erreur | `erreur()` envoie la page avec `Flight::halt()` | Outil prévu par Flight, même comportement qu'en séance 4 | Exception attrapée à un seul endroit : plus testable, mais ajoute une classe et un gestionnaire |
| Message de confirmation | Fonctions `annoncer()` et `lire_message()` dans `helpers.php` | Le besoin est petit, et `afficher()` doit lire ce message | Classe `Session` : mieux séparée, mais un fichier de plus pour un seul message |
| Majuscules dans les adresses | Refusées (`flight.case_sensitive`) | Mêmes adresses qu'en séance 4, une page n'a qu'une adresse | Réglage par défaut de Flight : `/Equipements` serait accepté |
| Méthode refusée | `Flight::map('methodNotFound', ...)` affiche notre page 405 | La page garde la mise en page et le français | Réponse par défaut de Flight : texte brut en anglais |
| Défi | C, page d'erreur générale | Par défaut, Flight n'enregistre pas l'erreur : on ne sait pas ce qui a cassé | A : aucun client pour l'API ; B : journal qui grossit sans fin ; D : inutile avec des modèles `static` |
| CSRF | Pas de protection, limite connue | La séance est une migration à comportement égal | Jeton en session : plus sûr, mais change les deux formulaires et ajoute un refus 403 |

## Détails

- `flight.allow_method_override` est désactivé : sinon, un simple lien `/prets/3/retour?_method=POST` enregistrerait un retour.
- `texte()` traite `?q[]=x` comme un champ vide. Sans elle, PHP signale un tableau converti en texte, et Flight répond 500.
- La page des retards, ajoutée en séance 4, est conservée : il y a sept routes.
- Le détail des erreurs 500 va dans `data/erreurs.log`, hors du dossier public et ignoré par Git.
