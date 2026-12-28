# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003373 |
| **Nom et prénom** | RAZAFINDRALAMBO Nahary Finaritra Kevin |
| **Date** | 28/12/2026 |
| **Durée réelle** | 1 h 30, pauses comprises |
| **Dépôt public** | https://github.com/Kei-Shiro/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | `2f78e19` (avant ce journal) |
| **Système et version de PHP** | Windows 11, PHP 8.3.30 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☑ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☑ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☑ | ☐ | ☐ |
| Écrire un test automatisé simple | ☐ | ☑ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☑ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

> Le SQL mêlé à la logique dans les actions.

---

## 2. Journal des étapes

*J'ai choisi la conception (`seance-04/CONCEPTION.md`), le code a été écrit avec l'IA à partir de ces choix.*

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | Dossier `seance-04/`, `Database`, modèle `Equipement` | | |
| | 2 | `autoload.php`, `config/`, nouveau `index.php`, essai de `Equipement::tous()` | | |
| | 3 | `Request`, `Controller`, `Router`, trois contrôleurs, modèle `Pret`, vues déplacées, `src/` et `templates/` supprimés | | |
| | 4 | `tests/modeles.php` sur une base temporaire | Windows refuse de supprimer la base temporaire | Fermer la connexion avant de supprimer le fichier |
| | 5 | Règle des 14 jours dans `Pret`, audit avec `grep` | Le troisième `grep` du TP ne peut rien trouver : `$` y signifie « fin de ligne » | Recherche refaite avec `grep -rnF -e '$_GET' -e '$_POST'` |
| | 6 | Défi B : page `/prets/retards` | Tableau trop large sur mobile | Libellés raccourcis et `table-responsive` |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> *Rédigé en partie avec l'aide de l'IA.*
>
> Une méthode `static` appartient à la classe : on l'appelle sans créer d'objet, par exemple `Database::connexion()`.
>
> La propriété statique garde sa valeur entre les appels. La connexion est ouverte une seule fois par requête et partagée par les modèles.
>
> `self::` désigne la classe et donne accès à ce qui est statique. `$this->` désigne l'objet courant et n'existe pas dans une méthode statique.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> *Rédigé en partie avec l'aide de l'IA.*
>
> PHP l'appelle quand le code utilise une classe qui n'est pas encore chargée (`new`, appel statique, `extends`).
>
> Le chargeur ne trouve pas le fichier et PHP s'arrête : `Class "App\Models\Equipement" not found`. Sous Linux, une simple différence de majuscule suffit.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> *Corrigé rédigé avec l'IA.*
>
> Le routeur l'appelle depuis l'extérieur de la classe, pour les erreurs 404 et 405. `vue()` et `rediriger()` ne servent qu'aux contrôleurs, donc elles restent protégées.
>
> La règle est écrite à un seul endroit, elle vaut pour tout le code qui crée un prêt et elle se teste sans navigateur.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> *Corrigé rédigé avec l'IA.*
>
> Le routeur, les contrôleurs et les vues ne sont pas testés. Ils dépendent d'une requête HTTP, envoient des en-têtes ou du HTML, et `exit` arrêterait le script de test.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> *Corrigé rédigé avec l'IA.*
>
> Un seul fichier de l'application : `app/Models/Pret.php`. J'ai aussi ajouté deux vérifications dans `tests/modeles.php`.
>
> En séance 2, il aurait aussi fallu modifier un seul fichier, `formulaire.php`. Mais la validation y est mêlée au SQL et au HTML, et la règle ne se teste qu'en envoyant le formulaire.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 23 écrites, 23 réussies | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Rien | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Rien | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Rien, mais ce motif ne peut rien trouver. Refait avec `grep -rnF -e '$_GET' -e '$_POST'` : rien non plus | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | 26 requêtes comparées avec la séance 3 : mêmes codes. La redirection après un POST est en 303, comme en séance 3 | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : `app/Models/Pret.php`. Un prêt de 14 jours est accepté, un prêt de 15 jours est refusé (`regle-14-jours.png`).
- **Même modification dans la séance 2 : fichiers concernés** : `formulaire.php`, qui contient aussi le SQL et le HTML du formulaire.
- **Conclusion sur la séparation des responsabilités** : le nombre de fichiers est le même. Le gain est ailleurs : la règle est isolée dans le modèle et elle se teste sans navigateur. *(Rédigé avec l'IA.)*

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

L'IA a écrit le code à partir de mes choix de conception et rédigé une partie des réponses. Aucune question technique notée.

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Warning: unlink(...\pre3F2A.tmp): Resource temporarily unavailable in ...\seance-04\tests\modeles.php on line 58` | La connexion PDO gardait la base temporaire ouverte, et Windows refuse de supprimer un fichier ouvert | `Database::fermer()` avant `unlink()` | Fermer une ressource avant de supprimer son fichier |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, prêts en retard
- **Démarche suivie** : `Pret::enRetard()` cherche les prêts non rendus dont la date prévue est dépassée, `PretController::retards()` les passe à la vue `retards.php`.
- **Résultat** (captures dans `journal/seance-04/captures/`) : la page affiche le prêt de Hery, prévu pour le 20 décembre, avec 8 jours de retard (`retards-1280.png`, `retards-360.png`).
- **Limites constatées** : la page montre les noms des emprunteurs à tout visiteur, car l'application n'a pas de connexion.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

*Corrigé rédigé avec l'IA, donc pas de mémoire.*

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modèle lit et écrit les données et applique les règles de gestion, comme la durée maximale de 14 jours dans `Pret`.
>
> La vue affiche en HTML des données déjà prêtes.
>
> Le contrôleur lit la requête, appelle le modèle, puis choisit une vue ou une redirection.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> La vue ne doit pas accéder à la base de données.
>
> Le modèle ne doit pas produire de HTML ni lire `$_GET` ou `$_POST`.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Il charge le fichier d'une classe à sa première utilisation, sans `require` pour chaque classe. Il retire le préfixe `App\` et remplace les `\` par des `/` : `App\Models\Pret` se trouve dans `app/Models/Pret.php`.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> C'est rapide et répétable : une commande relance toutes les vérifications après chaque modification. Le test porte seulement sur les règles et les données, sur une base temporaire, donc la vraie base n'est pas touchée.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode `static` s'appelle sur la classe, sans objet : `Equipement::trouver(3)`. Une méthode d'instance s'appelle sur un objet et utilise ses propriétés avec `$this` : `$requete->chemin()`, ou `$this->vue(...)` dans un contrôleur.

**6. Deux limites de ce MVC fait maison**

> Il faut écrire et maintenir soi-même le routeur, le chargeur et la validation.
>
> Des fonctions courantes manquent, comme la protection CSRF des formulaires et la connexion des utilisateurs.

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 80 %
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** : *(Rédigé avec l'IA.)*
  1. Le routage (`app/Core/Router.php`).
  2. La validation du formulaire (`Pret::valider()`).
  3. Le rendu des vues (`vue()` dans `app/Core/Controller.php`).
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☑ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☑ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☑ | ☐ |
| Écrire un test automatisé simple | ☐ | ☑ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☑ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
