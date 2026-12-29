# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003373 |
| **Nom et prénom** | RAZAFINDRALAMBO Nahary Finaritra Kevin |
| **Date** | 29/12/2026 |
| **Durée réelle** | 2 h 40, pauses comprises |
| **Dépôt public** | https://github.com/Kei-Shiro/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | `def38cf` (avant ce journal) |
| **Système et version de Composer et PHP** | Windows 11, Composer 2.9.2, PHP 8.3.30 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☑ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☑ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☑ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☑ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☑ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

> 1. Le routage (`app/Core/Router.php`).
> 2. La validation du formulaire (`Pret::valider()`).
> 3. Le rendu des vues (`vue()` dans `app/Core/Controller.php`).

---

## 2. Journal des étapes

*J'ai choisi la conception (`seance-05/CONCEPTION.md`), le code a été écrit avec l'IA à partir de ces choix.*

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | `composer.json`, installation de Flight 3.19.6, chargement PSR-4, `app/autoload.php` supprimé | | |
| | 2 | `public/index.php`, routes de l'accueil et de l'inventaire, `afficher()` et `erreur()` | `?q[]=x` donne une erreur 500 avec la ligne du TP | Fonction `texte()`, qui traite un tableau comme un champ vide |
| | 3 | `PretController` migré, pages 404 et 405, `Router`, `Request` et `Controller` supprimés | Par défaut, un lien avec `?_method=POST` passe pour un POST | `flight.allow_method_override` désactivé |
| | 4 | Tableau de comparaison, 46 requêtes comparées avec la séance 4 | | |
| | 5 | Lecture de `Router.php`, `Route.php` et `Engine.php` | | |
| | 6 | Défi C : page d'erreur 500 et journal `data/erreurs.log` | Si la mise en page est cassée, un morceau de page suit le message d'erreur | Vider aussi les tampons avant le message de secours |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> *Corrigé rédigé avec l'IA.*
>
> `composer.lock` contient la version exacte de chaque bibliothèque installée, ici Flight 3.19.6. `composer.json` ne donne qu'une plage : `^3.19`. On le versionne pour que tout le monde installe les mêmes versions.
>
> `composer install` installe les versions écrites dans le lock. `composer update` cherche des versions plus récentes permises par `composer.json`, puis réécrit le lock.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> *Rédigé en partie avec l'aide de l'IA.*
>
> C'est Flight. Mon code donne seulement le nom de la classe et de la méthode, dans `config/routes.php`.
>
> Avec `int $id`, la page répond 500 : `TypeError : App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given`.
>
> Une adresse est du texte, donc Flight transmet `"2"`. Son fichier `Dispatcher.php` est en mode strict (`strict_types=1`), qui interdit la conversion automatique. La méthode reçoit donc `string $id`, puis fait `(int) $id`.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> *Rédigé en partie avec l'aide de l'IA.*
>
> | Fonction | Séance 4 (code écrit par moi) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
> |---|---|---|---|
> | Lecture de la méthode et du chemin | `Request::methode()` et `chemin()` | `Flight::request()->method` et `->url` | 5 (`chemin()` reste une fonction d'aide) |
> | Correspondance des routes | `Router::repartir()`, motifs dans `routes.php` | `Flight::route()` | 25 |
> | Paramètres d'URL | `(\d+)` et `intval` dans le routeur | `@id:[0-9]+`, transmis en texte | 3 |
> | Lecture de GET et POST | `Request::get()` et `post()` | `Flight::request()->query` et `->data` | 10 |
> | Rendu des vues | `Controller::vue()`, `extract()` et tampon | `Flight::render()` | 5 |
> | Réponses 404 et 405 | Fin de `Router::repartir()` | `Flight::map('notFound')` et `Flight::map('methodNotFound')` | 5 |
> | Redirection | `Controller::rediriger()` | `Flight::redirect()` | 6 |
> | Chargement des classes | `app/autoload.php` | Composer, PSR-4 | 13 |
>
> Flight trouve la route, crée le contrôleur et l'appelle. Il lit aussi la requête, affiche les vues et redirige.
>
> Il reste à ma charge la logique métier et la validation dans les modèles, l'accès à la base et le HTML des vues.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> *Corrigé rédigé avec l'IA.*
>
> Flight ajoute `HEAD` à chaque route `GET` : `HEAD /equipements` répond 200, alors que mon routeur répondait 405. Il transmet aussi l'identifiant en texte, alors que mon routeur le convertissait avec `intval`.
>
> La documentation dit comment utiliser la bibliothèque. Le code source montre ce qu'elle fait vraiment, y compris ses valeurs par défaut.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil | Oui |
| `GET /equipements/2` | 200, fiche de l'ordinateur portable | Oui |
| `GET /equipements/abc` | 404, notre page « Page introuvable. » (`erreur-404.png`) | Oui |
| `GET /equipements/999` | 404, « Aucun équipement ne correspond à cette adresse. » | Oui |
| `POST /prets/nouveau` avec des données invalides | 422, formulaire réaffiché avec les erreurs (`saisie-refusee.png`) | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers la fiche, puis message de confirmation (`pret-enregistre.png`) | Oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405, en-tête `Allow: POST, OPTIONS` (`erreur-405.png`) | Oui |
| `php tests/modeles.php` | 23 vérifications, 23 réussies | Oui |

Les 46 requêtes comparées avec la séance 4 donnent 39 réponses identiques. Les 7 autres diffèrent par `HEAD` (200 au lieu de 405), `OPTIONS` (204 au lieu de 405) et l'en-tête `Allow`, que Flight complète. Pour `DELETE /prets/nouveau`, Flight annonce seulement `POST, OPTIONS`, alors que `GET` marche aussi.

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `flight/net/Route.php`, lignes 151 à 156, dans `matchUrl()`. `@id:[0-9]+` devient `(?P<id>[0-9]+)`.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405. `flight/Engine.php`, ligne 702, à la fin de `_start()` : l'adresse correspond à une route, mais pas la méthode.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303, le même qu'en séance 4. `flight/Engine.php`, ligne 928 : `_redirect(string $url, int $code = 303)`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

L'IA a écrit le code à partir de mes choix de conception et rédigé une grande partie des réponses. Aucune question technique notée.

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `ErrorException : Array to string conversion` dans `app/Controllers/EquipementController.php:13` | L'adresse `?q[]=x` envoie un tableau, et la ligne du TP le convertit en texte. Flight transforme l'avertissement de PHP en erreur 500 | Fonction `texte()` dans `app/helpers.php` | Vérifier le type d'une valeur reçue avant de s'en servir |
| `TypeError : App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given` dans `app/Controllers/EquipementController.php:18` (essai demandé par la partie 2) | Flight transmet les paramètres en texte, en mode strict | `string $id`, puis `(int) $id` | Convertir soi-même les paramètres d'adresse |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C, page d'erreur générale
- **Démarche suivie** : `Flight::map('error', ...)` note l'erreur avec `journaliser()`, efface la page commencée, puis affiche notre page 500. *(Code écrit avec l'IA.)*
- **Résultat** (captures dans `journal/seance-05/captures/`) : testé avec une base vide, une vue cassée, une mise en page cassée et le dossier `data/` absent. Le visiteur ne voit aucun détail technique (`erreur-500.png`).
- **Limites constatées** : le journal grossit sans fin et personne n'est prévenu d'une erreur.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

*Corrigé rédigé avec l'IA, donc pas de mémoire.*

**1. Apport de Composer à un projet PHP**

> Composer installe les bibliothèques avec leurs dépendances, dans des versions compatibles, et génère le chargeur automatique (`vendor/autoload.php`). Ici, il installe Flight et remplace `app/autoload.php`.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> `composer.lock` note les versions exactes, donc tout le monde installe les mêmes. `vendor/` est lourd et se recrée avec `composer install`.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Il transforme le motif en expression régulière et le compare à l'adresse. Si l'adresse et la méthode HTTP correspondent, il crée le contrôleur et appelle la méthode avec les paramètres.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Flight transmet `@id` en texte, alors que mon routeur le convertissait avec `intval`.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> La validation des règles métier (`Pret::valider()`) et les modèles avec leurs requêtes SQL (`Equipement`, `Pret`).

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Pour : le routage, les requêtes, les réponses et les redirections sont déjà écrits et testés.
>
> Contre : on dépend d'un code extérieur, avec des réglages par défaut à connaître. Par exemple, Flight accepte `/Equipements` comme `/equipements`, et je l'ai désactivé.

---

## 9. Bilan

- **Une notion maintenant claire** : la plupart
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 75 %
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☑ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☑ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☑ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☑ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
