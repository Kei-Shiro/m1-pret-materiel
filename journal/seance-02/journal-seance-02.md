# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003373 |
| **Nom et prénom** | RAZAFINDRALAMBO Nahary Finaritra Kevin |
| **Date** | 22/12/2026 |
| **Durée réelle** | 2 h 30 |
| **Dépôt public** | https://github.com/Kei-Shiro/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | `9c65154` (avant ce journal) |
| **Système et version de PHP** | Windows 11, PHP 8.3.30 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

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
| | 1 | Trous de `schema.sql`, `db.php` et `init.php` complétés, `php init.php` lancé deux fois | Aucune | |
| | 2 | Tableau de `liste.php` rempli par la base, pastilles, message « Aucun équipement » | Aucune | |
| | 3 | `formulaire.php` : validation, transaction, redirection | Aucune | |
| | 4 | `detail.php` : fiche, historique, erreur 404 | Aucune | |
| | 5 | `inc/header.php` et `inc/footer.php` | Aucune | |
| | 6 | Recherche dans `liste.php`, puis les deux expériences | Aucune | |
| | 7 | Défi A : bouton « Enregistrer le retour » et `retour.php` | Aucune | |

### Questions posées par le TP

*Réponses reprises du corrigé de la séance.*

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

Usage estimé à 70 %, questions non notées.

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Fatal error:  Uncaught PDOException: SQLSTATE[HY000]: General error: 1 near "eau": syntax error in seance-02/liste.php:9` | Provoquée en recherchant `l'eau` avec la requête concaténée (reproduite le 28/12/2026) : l'apostrophe ferme la chaîne SQL | Requête préparée | Ne jamais coller une valeur dans une chaîne SQL |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, retour de prêt
- **Démarche suivie** : un petit formulaire POST par prêt en cours, avec l'identifiant du prêt en champ caché. `retour.php` refuse les autres méthodes (405), vérifie que le prêt existe et n'est pas déjà rendu (404), puis met à jour le prêt et l'équipement dans une transaction avant de rediriger vers la fiche. POST et non GET, car l'action modifie la base : un lien pourrait être ouvert par erreur ou préchargé.
- **Résultat** (captures dans `journal/seance-02/captures/`) : `defi-a-retour.png`. Le prêt affiche « Rendu le 2026-12-22 » et VP-001 redevient « Disponible ».
- **Limites constatées** : pas de confirmation ni d'annulation, un retour peut être enregistré avant la date de sortie, et rien ne vérifie qui clique (pas de connexion, pas de jeton CSRF).

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

*Réponses reprises du corrigé de la séance, donc pas de mémoire.*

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

- **Une notion maintenant claire** : toutes les notions de la séance
- **Une notion encore floue** : aucune
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune
- **Part du travail assistée par l'IA** (estimation en %) : 70 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. `$pdo = connecter();` est répété dans chaque page.
  2. L'import de l'en-tête est répété dans chaque page.
  3. Aucun autre repéré.
- **Question à poser en début de séance 3** : non précisée

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☑ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☑ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☑ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☑ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
