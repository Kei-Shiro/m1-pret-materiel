# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003373 |
| **Nom et prénom** | RAZAFINDRALAMBO Nahary Finaritra Kevin |
| **Date** | 21/12/2026 |
| **Durée réelle** | 1 h 20 |
| **Dépôt public** | https://github.com/Kei-Shiro/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | `cf61b69` |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☑ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☑ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☑ | ☐ |
| Tests responsive | ☐ | ☑ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 21:51 | 1 | Squelette de `liste.html`, trous remplis, trois équipements ajoutés | Je ne savais plus si on écrit `UTF-8` ou `utf-8` | Les deux marchent, j'ai gardé `UTF-8` |
| 21:51 | 2 | Formulaire de prêt, essais avec un champ vide et un e-mail sans @ | Mettre ou non le micro en panne dans la liste | Je ne mets que les équipements disponibles |
| 21:52 | 3 | Navbar, tableau, pastilles, formulaire en carte, page d'accueil avec deux cartes | Les deux dates restaient l'une sous l'autre | Il manquait la `row` autour des deux `col-md-6` |
| 21:53 | 4 | Tests à 360, 768 et 1280 px dans F12 | Barre de défilement horizontale sur la liste à 360 px | Colonne Référence masquée sous 576 px |
| 21:53 | 5 | Page détail en carte, historique en `list-group` | Le titre « VP-001 · Vidéoprojecteur » passe sur deux lignes à 360 px | Laissé ainsi, ça reste lisible |
| 21:54 | 6 | Défi A : bouton « Mode sombre » et `js/theme.js` | Le thème revenait en clair en changeant de page | Sauvegarde du choix dans `localStorage` |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Sans `meta viewport`, le téléphone fait comme s'il avait un grand écran et réduit toute la page, donc on doit zoomer pour lire. Avec, la page prend la largeur réelle du téléphone et les classes responsive de Bootstrap marchent. `thead` et `tbody` séparent les titres des données : c'est plus propre, et plus tard on ne générera que les lignes du `tbody`.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> `id` sert dans la page (le `for` du label, le CSS, le JS) et doit être unique. `name` sert à l'envoi : c'est le nom sous lequel la valeur part au serveur. PHP utilisera `name`, avec `$_POST['email']` par exemple.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Chez moi le menu se replie sous 576 px, parce que j'ai mis `navbar-expand-sm`. Avec seulement deux liens et le bouton du thème, ça tient déjà sur une tablette.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 4, niveau 2 (tests responsive)
- **Essai seul avant le prompt** (durée, résultat) : 10 min. J'ai essayé `table-sm` pour réduire les marges des cellules, mais le tableau dépassait toujours à 360 px.
- **Prompt envoyé** : « Mon tableau Bootstrap de quatre colonnes dépasse de l'écran à 360 px. Comment cacher une colonne seulement sur petit écran ? »
- **Réponse retenue** (résumé) : mettre `d-none d-sm-table-cell` sur le `th` et sur chaque `td` de la colonne. La colonne est masquée sous 576 px et réapparaît au-dessus.
- **Réponse rejetée ou modifiée**, avec la raison : l'IA proposait aussi d'entourer le tableau d'un `table-responsive`. Je ne l'ai pas gardé : sur téléphone, faire défiler le tableau sur le côté est moins pratique, et la référence n'est pas utile pour choisir un équipement.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : page « Display » de la documentation Bootstrap, puis F12 à 360, 576 et 768 px : plus de barre horizontale, colonnes bien alignées.
- **Apprentissage** (une phrase, avec vos mots) : il faut `d-sm-table-cell` et pas `d-sm-block`, sinon la cellule n'est plus une cellule de tableau et la colonne se décale.

### Échange n° 2

- **Partie / niveau** : partie 6, niveau 3 (défi A)
- **Essai seul avant le prompt** : 15 min. Le bouton changeait bien `data-bs-theme`, mais le thème revenait en clair sur la page suivante.
- **Prompt envoyé** : « Mon bouton "Mode sombre" change `data-bs-theme` sur la balise `html`, mais quand je change de page le thème revient en clair. Pourquoi, et comment garder le choix ? »
- **Réponse retenue** : chaque page est un nouveau chargement, donc le JavaScript repart de zéro. Il faut enregistrer le choix dans `localStorage` au clic et le relire au démarrage du script.
- **Réponse rejetée ou modifiée** : l'IA avait écrit deux fonctions, une pour lire et une pour écrire, plus un test de `prefers-color-scheme`. J'ai tout regroupé dans une seule fonction `appliquer()` et laissé de côté le thème du système, pour garder un script court que je comprends en entier.
- **Vérification effectuée** : navigation entre les quatre pages et rechargement en mode sombre ; dans F12, onglet Application, la clé `theme` vaut bien `dark` ou `light`.
- **Apprentissage** : `localStorage` garde une valeur texte pour le site, même après fermeture du navigateur.

### Échange n° 3

- **Partie / niveau** : partie 6, niveau 3 (défi A, limite constatée)
- **Essai seul avant le prompt** : 5 min. J'ai déplacé la balise `script` plus haut dans le `body`, sans effet visible.
- **Prompt envoyé** : « En mode sombre, je vois un éclair blanc à chaque chargement de page. D'où vient-il ? »
- **Réponse retenue** : le navigateur affiche la page en thème clair (l'attribut écrit dans le HTML) avant de lire `theme.js`, placé en fin de page. Le thème sombre n'arrive qu'après.
- **Réponse rejetée ou modifiée** : l'IA proposait un petit script dans le `head`, avant le CSS, qui pose l'attribut avant l'affichage. Je ne l'ai pas appliqué : je ne comprends pas encore bien l'ordre de lecture et d'affichage, et je ne voulais pas ajouter une ligne que je ne saurais pas expliquer. C'est noté dans les limites et dans le bilan.
- **Vérification effectuée** : rechargement en mode sombre, l'éclair est visible, surtout avec la limitation réseau « Slow 4G » de F12.
- **Apprentissage** : le navigateur commence à afficher la page avant d'avoir lu les scripts placés à la fin.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Barre de défilement horizontale à 360 px sur la liste | Les quatre colonnes ne tiennent pas, le tableau dépasse de l'écran | `d-none d-sm-table-cell` sur la colonne Référence | Tester chaque page en 360 px avant de passer à la suite |
| Dates l'une sous l'autre même en grand écran | `col-md-6` sans `row` autour | Ajout de `<div class="row g-3">` | Toujours une `row` comme parent des `col` |
| Thème clair à chaque changement de page | Le JavaScript repart de zéro à chaque chargement | Choix enregistré dans `localStorage` et relu au démarrage | Penser que chaque page est un nouveau chargement |
| validator.w3.org répond « 503 Service Unavailable » | Site du validateur indisponible | Même validateur (vnu.jar) lancé en local | Garder la version locale sous la main |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, thème sombre
- **Démarche suivie** : `data-bs-theme` sur la balise `html`, un bouton dans la navbar et `js/theme.js` (une quinzaine de lignes) qui change l'attribut au clic et retient le choix dans `localStorage`. J'ai utilisé `bg-body-tertiary` pour la navbar et le pied de page, parce que cette classe suit le thème tout seul.
- **Résultat** (captures dans `journal/seance-01/captures/`) : `liste-1280-sombre.png`, `formulaire-360-sombre.png`, `menu-ouvert-360-sombre.png`
- **Limites constatées** : en mode sombre, on voit un éclair blanc au chargement, car le script est lu en fin de page. Le choix du système (`prefers-color-scheme`) n'est pas pris en compte.

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `header` pour le haut de page avec la navigation, `nav` pour le bloc de liens, `main` pour le contenu propre à la page, `footer` pour le bas de page. On peut aussi citer `section` pour regrouper une partie avec son titre.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Pour lier le texte au champ. Cliquer sur le texte met le focus dans le champ, et un lecteur d'écran lit le bon intitulé. Il faut que `for` et `id` soient identiques.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px on est sous le seuil `md` (768 px), donc le bloc prend 12 colonnes, toute la ligne. À 900 px il prend 6 colonnes sur 12, la moitié.

**4. Différence entre `container` et `container-fluid`**

> `container` a une largeur maximale qui change selon l'écran et reste centré, `container-fluid` fait toujours 100 % de la largeur.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Si les sélecteurs ont le même poids, c'est la règle lue en dernier qui gagne, donc `style.css` puisqu'il vient après Bootstrap. Si le sélecteur de Bootstrap est plus précis, c'est lui qui gagne quand même.

**6. Intérêt et coût d'un framework CSS**

> On gagne beaucoup de temps et le site est responsive presque sans effort. En échange on charge tout un fichier dont on utilise une petite partie, le HTML est rempli de classes et les sites finissent par se ressembler.

---

## 7. Bilan

- **Une notion maintenant claire** : les classes d'affichage par taille d'écran, comme `d-none d-sm-table-cell`
- **Une notion encore floue** : comment éviter l'éclair blanc au chargement en mode sombre
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune
- **Part du travail assistée par l'IA** (estimation en %) : 30 %
- **Question à poser en début de séance 2** : en PHP, comment savoir quel équipement afficher sur `detail.html`, puisque le lien « Voir » n'envoie rien pour l'instant ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☑ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☑ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☑ |
| Grille Bootstrap | ☐ | ☐ | ☑ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
