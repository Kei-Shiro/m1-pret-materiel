# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | |
| **Nom et prénom** | |
| **Date** | 21/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | `4bf6ed9` |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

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

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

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
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** : en PHP, comment savoir quel équipement afficher sur `detail.html`, puisque le lien « Voir » n'envoie rien pour l'instant ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
