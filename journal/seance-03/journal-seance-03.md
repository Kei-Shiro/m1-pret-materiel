# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003373 |
| **Nom et prénom** | RAZAFINDRALAMBO Nahary Finaritra Kevin |
| **Date** | 28/12/2026 |
| **Durée réelle** | 29 min |
| **Dépôt public** | https://github.com/Kei-Shiro/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | `c4f9883` (avant ce journal) |
| **Système et version de PHP** | Windows 11, PHP 8.3.30 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☑ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☑ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☑ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☑ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. `$pdo = connecter();` est répété dans chaque page.
2. L'import de l'en-tête est répété dans chaque page.
3. 

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | Dossier `public/`, `src/config.php`, connexion unique dans `src/db.php`, `chemin_courant()` | | |
| | 2 | Table des six routes, `repartir()`, actions provisoires | | |
| | 3 | Actions, gabarits, `vue()`, `rediriger()`, `erreur()`, `init.php` adapté | | |
| | 4 | Neuf requêtes testées avec `curl`, tableau de la section 3 | | |
| | 5 | Base placée dans `public/`, puis remise dans `data/` | | |
| | 6 | Défi B : message de confirmation en session | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Sans `rtrim`, `/equipements/` ne correspond à aucune route et donne 404. Avec `rtrim`, la barre finale disparaît et la liste s'affiche.
>
> Seul `public/` est accessible au navigateur. Le code, la configuration et la base restent hors d'atteinte.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> `...` déballe le tableau : chaque valeur devient un argument de la fonction. `[3]` donne `action_detail(3)`.
>
> 404 veut dire que l'adresse n'existe pas, 405 qu'elle existe mais refuse cette méthode.
>
> L'expression régulière capture du texte. On convertit une seule fois, et chaque action reçoit le bon type.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Un seul : `public/index.php`.
>
> Chaque ancienne page appelait `$pdo = connecter();`. Elle répétait aussi l'inclusion de `inc/db.php`, de l'en-tête et du pied de page. Maintenant, `index.php` charge les fichiers une fois et `vue()` ajoute la mise en page.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Les bases, les mots de passe et la configuration se rangent hors du dossier public. Le serveur envoie tel quel tout fichier de ce dossier qui n'est pas du PHP. Un mot de passe ne se met pas non plus dans Git.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, accueil | Oui |
| `GET /equipements/` | 200, inventaire : la barre finale est retirée | Oui |
| `GET /equipements/3?q=x` | 200, fiche RP-003 : le paramètre est ignoré | Oui |
| `GET /equipements/999` | 404, « Aucun équipement ne correspond à cette adresse. » | Oui |
| `GET /equipements/abc` | 404, « Page introuvable. » : `\d+` refuse les lettres | Oui |
| `POST /equipements` | 405, en-tête `Allow: GET` | Oui |
| `GET /prets/3/retour` | 405, en-tête `Allow: POST` | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 409, « Ce prêt a déjà été rendu. » | Oui |
| `GET /index.php` | 404 : aucune route ne correspond à cette adresse | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : 200, le fichier entier (20 480 octets) se télécharge. En l'ouvrant, on lit les noms et les e-mails des emprunteurs.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois.
- **Explication du risque** : il suffit de connaître ou de deviner l'adresse pour copier toute la base, sans mot de passe.
- **Règle d'architecture retenue** : `public/` ne contient que `index.php`, le CSS et le JavaScript. Tout le reste est à côté.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 5, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : pas de réponse trouvée seul
- **Prompt envoyé** : où faut-il ranger une base ou un mot de passe, et pourquoi ? Quelle est la bonne réponse ?
- **Réponse retenue (résumé)** : hors du dossier public, car le serveur envoie tel quel un fichier qui s'y trouve.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : expérience de la partie 5, `/pret.sqlite` répond 200 dans `public/` et 404 dans `data/`.
- **Apprentissage (une phrase, avec vos mots)** : le code, la configuration et la base de données restent hors de portée du navigateur.

### Échange n° 2

- **Partie / niveau** : auto-évaluation finale
- **Essai seul avant le prompt (durée, résultat)** : aucun, corrigé demandé directement
- **Prompt envoyé** : quelles sont les réponses aux six questions, dont le rôle de `ob_start()` et `ob_get_clean()` dans `vue()` ?
- **Réponse retenue (résumé)** : le corrigé des six questions, que j'ai reformulé en section 8.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : non précisée
- **Apprentissage (une phrase, avec vos mots)** : `ob_get_clean()` récupère l'affichage sous forme de chaîne, ce qui permet à `vue()` d'insérer la page dans `layout.php`.

### Échange n° 3

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : non précisé
- **Prompt envoyé** : je ne saurais pas expliquer `ob_start()` et `ob_get_clean()`.
- **Réponse retenue (résumé)** : `ob_start()` retient l'affichage du gabarit, `ob_get_clean()` le rend sous forme de texte. `vue()` le place ensuite dans `layout.php`, entre l'en-tête et le pied de page.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : non précisée
- **Apprentissage (une phrase, avec vos mots)** : 

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, message de confirmation
- **Démarche suivie** : la redirection crée une nouvelle requête, donc les variables sont perdues. `annoncer()` garde le message en session et `lire_message()` l'efface en le lisant.
- **Résultat** (captures dans `journal/seance-03/captures/`) : « Prêt enregistré. » s'affiche une fois (`defi-b-pret-enregistre.png`) et disparaît après F5 (`defi-b-apres-actualisation.png`).
- **Limites constatées** : un seul message à la fois, et pas de jeton CSRF sur les formulaires.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

*Réponses reformulées avec mes mots après un corrigé donné par l'IA, donc pas entièrement de mémoire.*

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> `public/index.php` reçoit toutes les requêtes et décide du code à lancer. En séance 2, au contraire, chaque page devait refaire la connexion, les inclusions et la mise en page.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> C'est le seul dossier accessible depuis le navigateur. Le code, la configuration et la base de données restent donc hors de portée.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Cette variable contient l'adresse demandée, paramètres compris, par exemple `/equipements/3?q=cam`. `parse_url(..., PHP_URL_PATH)` n'en conserve que le chemin, `/equipements/3`, et `rtrim` supprime l'éventuelle barre oblique à la fin.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> Le code 404 signifie que l'adresse n'existe pas. Le code 405 signifie qu'elle existe, mais que la méthode HTTP utilisée n'est pas autorisée.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> Après `ob_start()`, l'affichage est mis en attente au lieu de partir vers le navigateur. `ob_get_clean()` récupère ce contenu sous forme de chaîne, puis vide et ferme le tampon. C'est ce qui permet à `vue()` d'insérer la page dans `layout.php`.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> D'une part, les actions mélangent les requêtes SQL et la logique. D'autre part, tout le code repose sur des fonctions globales, sans aucune classe.

---

## 9. Bilan

- **Une notion maintenant claire** : où stocker les informations sensibles
- **Une notion encore floue** : aucune
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `ob_start()` et `ob_get_clean()`, `seance-03/src/helpers.php`, lignes 38 et 40
- **Part du travail assistée par l'IA** (estimation en %) : 60 %
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Le SQL est mêlé à la logique dans les actions.
  2. Tout repose sur des fonctions globales, sans classe.
  3. Les formulaires n'ont pas de protection CSRF.
- **Question à poser en début de séance 4** : aucune

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☑ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☑ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☑ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☑ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
