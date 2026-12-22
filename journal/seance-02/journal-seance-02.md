# Journal de la séance 2 : PHP à l'ancienne et SQLite

> **Modèle fourni par l'enseignant.** Le nom et le numéro ETU montrent le format attendu : remplacez-les par les vôtres.
> Les réponses techniques et les résultats de tests correspondent au code de `seance-02/`. Les parties personnelles (niveau perçu, journal IA, bilan) sont des consignes ou des exemples fictifs : elles ne se recopient pas.

| | |
|---|---|
| **Numéro ETU** | ETU003373 |
| **Nom et prénom** | RAZAFINDRALAMBO Nahary Finaritra Kevin |
| **Date** | 22/12/2026 |
| **Durée réelle** | 2 h 30 *(durée prévue, notez la vôtre)* |
| **Dépôt public** | https://github.com/Kei-Shiro/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | `9c65154` |
| **Système et version de PHP** | Windows, PHP 8.3.6 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

*(Exemple de remplissage : une case par ligne, à cocher avant de commencer selon votre propre niveau.)*

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☑ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☑ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☑ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☑ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20 min | 1 | Trous de `schema.sql`, `db.php` et `init.php` complétés, `php init.php` lancé deux fois | Vérifier que la base n'est pas suivie par Git | `data/*.sqlite` dans `seance-02/.gitignore`, contrôle avec `git status` |
| 15 min | 2 | Tableau de `liste.php` rempli par la base, pastilles, message « Aucun équipement » | Une couleur différente selon l'état | Fonction `couleurEtat()` avec un `match`, placée dans `inc/db.php` |
| 45 min | 3 | `formulaire.php` : validation, transaction, redirection | Le navigateur bloque l'envoi du formulaire vide, la validation PHP n'est pas testée | `novalidate` ajouté sur `<form>` dans F12, le temps du test |
| 15 min | 4 | `detail.php` : fiche, historique, erreur 404 | Une adresse comme `?id=abc` ne doit pas provoquer d'erreur PHP | `filter_input` avec `FILTER_VALIDATE_INT`, puis `http_response_code(404)` |
| 15 min | 5 | `inc/header.php` et `inc/footer.php` | Titre et lien actif différents selon la page | Variables `$titre` et `$page` définies avant le `require` |
| 20 min | 6 | Recherche dans `liste.php`, puis les deux expériences | Le code corrigé semblait donner encore l'ancien résultat | OPcache gardait l'ancien fichier environ 2 s : serveur relancé avec `php -d opcache.enable=0 -S localhost:8000` |
| 20 min | 7 | Défi A : bouton « Enregistrer le retour » et `retour.php` | Empêcher un retour déclenché par un simple lien | Réponse 405 si la méthode n'est pas POST |

*(Le modèle indique la durée prévue de chaque partie, soit 2 h 30 au total. Dans votre journal, notez l'heure réelle, au fil du travail.)*

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Les deux exécutions affichent « Base créée : 4 équipements ». La première crée le fichier. La seconde supprime les tables (`DROP TABLE IF EXISTS`) puis les recrée : on revient aux données de départ et les prêts ajoutés entre-temps sont perdus.
>
> `PDO::ERRMODE_EXCEPTION` transforme toute erreur SQL en exception : le script s'arrête avec un message précis et, dans une transaction, on peut annuler. C'est le mode par défaut depuis PHP 8, mais l'écrire rend le choix visible.
>
> Le fichier `.sqlite` contient des données, pas du code. Il change à chaque prêt, Git ne sait pas fusionner un fichier binaire, il peut contenir des données personnelles (noms, e-mails) et `php init.php` le recrée.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Aucune différence de résultat : `<?= $x ?>` est le raccourci de `<?php echo $x ?>`. Aucun des deux n'échappe le texte, il faut toujours `e()`.
>
> `(int)` garantit qu'on écrit un nombre dans l'adresse, donc rien qui puisse casser l'attribut `href` ou injecter du HTML.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Avec la redirection, F5 recharge `detail.php` en GET : aucun nouveau prêt.
>
> Sans redirection, la page affichée est la réponse au POST. F5 renvoie donc le formulaire (le navigateur demande confirmation). Ici le contrôle de disponibilité bloque le doublon et affiche « Choisissez un équipement disponible », mais dans une application sans ce contrôle, le prêt serait enregistré deux fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> 33 lignes identiques dans chacune des quatre pages : 25 sur 28 pour l'en-tête et 8 sur 8 pour le pied de page. Seuls le titre et les deux liens de navigation changeaient.
>
> Si le fichier manque, `include` affiche un avertissement et continue, `require` arrête le script avec une erreur fatale. L'en-tête est indispensable, donc `require`.
>
> Les variables passent sans être déclarées : `header.php` compte sur `$titre` et `$page`, mais rien n'oblige la page à les définir. Un oubli ou une faute de frappe ne se voit pas tout de suite, et le fichier inclus peut écraser une variable de la page qui porte le même nom.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Non. La requête préparée suffit contre l'injection SQL, pour les valeurs (pas pour un nom de table ou de colonne). Elle enregistre très bien `<script>` dans la base : c'est à l'affichage que le danger apparaît, et là il faut `htmlspecialchars`.
>
> Elles ne sont pas interchangeables : l'une protège la base à l'écriture de la requête, l'autre protège le navigateur à l'affichage. Il faut les deux, plus la validation des données.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Cinq erreurs affichées (avec `novalidate`), rien enregistré. Capture `erreurs-formulaire.png` | Oui |
| E-mail invalide | Avec `rabe@` : « L'adresse e-mail n'est pas valide. », le nom, l'e-mail et l'équipement restent remplis | Oui |
| Retour antérieur à la sortie | Sortie 23/12, retour 20/12 : « Le retour prévu ne peut pas être antérieur à la sortie. » | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers `detail.php?id=1`, un prêt de plus, VP-001 passe à « Prêté ». Capture `pret-enregistre.png` | Oui |
| Actualisation (F5) après enregistrement | La fiche se recharge, toujours 4 prêts en base | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | `value` changée en `2` (PC-014) : « Choisissez un équipement disponible. », rien enregistré | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : `Caméra`, un seul équipement affiché (CA-007)
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :

  ```sql
  SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference
  ```

  Les 4 équipements s'affichent (`injection-sql-avant.png`). L'apostrophe saisie ferme la chaîne et la suite devient du SQL. Attention : c'est `LIKE '%'`, vrai pour toutes les lignes, qui affiche tout ; `'1'='1%'` est faux à cause du `%` final. Preuve : `zzz' OR '1'='1` ne donne aucun résultat, alors que `zzz' OR 1=1 --` affiche les 4 équipements, car `--` met la fin de la requête en commentaire.
- **Correction appliquée** (copiez la ligne de code) :

  ```php
  $requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
  $requete->execute(['%' . $q . '%']);
  ```

- **Résultat après correction** : « Aucun équipement ». La saisie est cherchée comme un simple texte (`injection-sql-apres.png`).

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<span><?= $pret['emprunteur'] ?></span>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : une fenêtre « XSS » s'ouvre dès l'arrivée sur la fiche, puis le nom de l'emprunteur apparaît vide (`xss-avant.png`).
- **Explication** : le navigateur reçoit une vraie balise `script` et l'exécute. Le code est en base, donc il s'exécute chez tous ceux qui ouvrent la fiche (XSS stockée) : il pourrait voler une session ou modifier la page.
- **Correction appliquée et résultat** : `<span><?= e($pret['emprunteur']) ?></span>`. Le navigateur reçoit `&lt;script&gt;` et affiche le texte sans l'exécuter (`xss-apres.png`).

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1 *(exemple fictif, pour montrer le niveau de détail attendu)*

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 10 min. L'`INSERT` et l'`UPDATE` fonctionnent, mais si le second échoue, le prêt reste enregistré.
- **Prompt envoyé** : « En PDO, comment faire pour que deux requêtes réussissent ensemble ou pas du tout ? Explique sans écrire ma page. »
- **Réponse retenue** (résumé) : `beginTransaction()`, les requêtes, `commit()`, et `rollBack()` dans le `catch`.
- **Réponse rejetée ou modifiée**, avec la raison : le `catch` proposé affichait le message SQL à l'écran. Il donne des détails sur la base, je relance l'exception à la place.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : page « Transactions et validation automatique » de php.net, puis erreur volontaire dans l'`INSERT` : l'équipement reste « Disponible ».
- **Apprentissage** (une phrase, avec vos mots) : tant que `commit()` n'est pas appelé, rien n'est définitif.

### Échange n° 2

*(Vos propres échanges, avec le prompt exact. Un journal sincère compte plus qu'un journal flatteur.)*

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Fatal error:  Uncaught PDOException: SQLSTATE[HY000]: General error: 1 near "eau": syntax error in seance-02/liste.php:9` | Recherche de `l'eau` avec la requête concaténée : l'apostrophe ferme la chaîne SQL | Requête préparée | Ne jamais coller une valeur dans une chaîne SQL |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, retour de prêt
- **Démarche suivie** : un petit formulaire POST par prêt en cours, avec l'identifiant du prêt en champ caché. `retour.php` refuse les autres méthodes (405), vérifie que le prêt existe et n'est pas déjà rendu (404), puis met à jour le prêt et l'équipement dans une transaction avant de rediriger vers la fiche. POST et non GET, car l'action modifie la base : un lien pourrait être ouvert par erreur ou préchargé.
- **Résultat** (captures dans `journal/seance-02/captures/`) : `defi-a-retour.png`. Le prêt affiche « Rendu le 2026-12-22 » et VP-001 redevient « Disponible ».
- **Limites constatées** : pas de confirmation ni d'annulation, un retour peut être enregistré avant la date de sortie, et rien ne vérifie qui clique (pas de connexion, pas de jeton CSRF).

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

*(Éléments de réponse attendus. Répondez avec vos mots, sans regarder ce modèle.)*

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET lit des données, avec les paramètres dans l'adresse : `detail.php?id=1` ou la recherche `liste.php?q=...`. POST modifie des données, envoyées dans le corps de la requête : l'enregistrement d'un prêt ou d'un retour.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> La structure de la requête est fixée avant l'arrivée des valeurs. Une valeur ne peut donc jamais devenir du SQL, et une apostrophe ne casse plus rien.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Il remplace les caractères spéciaux du HTML (`<`, `>`, `&`, guillemets) par des entités. Le texte s'affiche au lieu d'être interprété. Il évite la faille XSS.

**4. Pourquoi rediriger après un POST réussi ?**

> Pour que la page affichée vienne d'un GET. F5 ou le retour arrière ne renvoient pas le formulaire, donc pas de double enregistrement.

**5. Différence entre `include` et `require`**

> Fichier absent : `include` donne un avertissement et continue, `require` arrête le script.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Le SQL, la validation et le HTML sont mélangés dans le même fichier, donc difficiles à relire et à tester. Et la même logique est répétée d'une page à l'autre (connexion, transaction, lecture d'un équipement).

---

## 9. Bilan

*(Exemple fictif : un élève qui s'exprime avec ses mots. Écrivez le vôtre, à partir de ce que vous avez vraiment vécu.)*

- **Une notion maintenant claire** : la différence entre requête préparée et échappement. Avant, je pensais que l'une remplaçait l'autre. En voyant `<script>` enregistré dans la base alors que ma requête était préparée, j'ai compris que la première protège la base et la seconde protège la page.
- **Une notion encore floue** : le cas où deux personnes empruntent le même équipement en même temps. Je comprends que `AND etat = 'Disponible'` dans l'`UPDATE` et `rowCount()` servent à ça, mais je n'ai pas réussi à provoquer le problème pour le vérifier.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `seance-02/formulaire.php`, ligne 14. Je sais que `createFromFormat` lit la date, mais je ne sais pas à quoi sert le `!` devant `Y-m-d`.
- **Part du travail assistée par l'IA** (estimation en %) : 15 %. Une seule question, sur les transactions (échange n° 1).
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le SQL est au milieu des pages : si je renomme une colonne, je dois relire tous mes fichiers.
  2. J'ai recopié le même bloc de transaction (`beginTransaction`, `try`, `commit`, `rollBack`) dans `formulaire.php` et `retour.php`.
  3. Tout est dans le dossier servi par le serveur : en ouvrant `/init.php` dans le navigateur, j'ai remis ma base à zéro, et on peut télécharger `/data/pret.sqlite`.
- **Question à poser en début de séance 3** : où ranger les requêtes SQL pour que `liste.php`, `detail.php` et `formulaire.php` s'en servent sans les recopier ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☑ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☑ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☑ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
