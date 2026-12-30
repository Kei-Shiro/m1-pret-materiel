# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU003373 |
| **Nom et prénom** | RAZAFINDRALAMBO Nahary Finaritra Kevin |
| **Date** | 30/12/2026 |
| **Durée réelle** | 52 min, pauses comprises (13 h 08 à 14 h 00, sans la clôture) |
| **Dépôt public** | https://github.com/Kei-Shiro/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | `1918504` (avant ce journal) |
| **Système et version de Docker** | Windows 11, Docker 28.5.1, Docker Compose 2.40.3 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☑ | ☐ | ☐ |
| Lire un `Dockerfile` | ☐ | ☑ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☑ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☑ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☑ | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

> `docker --version` : `Docker version 28.5.1, build e180ab8`.
>
> `docker run hello-world` a d'abord été impossible, car Docker Desktop était fermé (message exact en section 6). Une fois ouvert, il affiche `Hello from Docker! This message shows that your installation appears to be working correctly.`

---

## 2. Journal des étapes

*J'ai choisi la conception (`seance-06/CONCEPTION.md`), le code a été écrit avec l'IA à partir de ces choix.*

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | Commandes du TP, puis `composer install` et les 23 tests lancés dans des conteneurs |  |  |
| | 2 | `Dockerfile`, `docker/`, `.dockerignore`, image construite et testée seule | Git peut donner à `entrypoint.sh` des fins de ligne Windows, que Linux ne comprend pas | `.gitattributes` impose les fins de ligne Linux à ce fichier |
| | 3 | `docker-compose.yml`, `DB_FILE` lue avec `getenv()`, erreurs envoyées au journal de PHP | Le port 8080 était pris par un autre conteneur de ma machine | Conteneur arrêté pendant la séance |
| | 4 | Expérience A : avec volume, avec `down -v`, sans volume |  |  |
| | 5 | Expérience B : quatre constructions mesurées |  |  |
| | 6 | Défi B : contrôle de santé, puis panne simulée |  |  |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> *Rédigé avec l'aide de l'IA.*
>
> `--rm` supprime le conteneur dès qu'il s'arrête. Sans elle, chaque commande laisse un conteneur arrêté sur le disque.
>
> `-v "${PWD}:/app"` relie le dossier courant de ma machine au dossier `/app` du conteneur. Les fichiers sont partagés dans les deux sens : le `vendor/` créé par le conteneur apparaît sur mon disque.
>
> Le conteneur apporte son propre PHP (8.3.38), donc celui de ma machine (8.3.30) ne compte pas. Il faut seulement une version acceptée par `composer.json`, ici 8.1 ou plus.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> *Rédigé avec l'aide de l'IA.*
>
> Les dépendances changent rarement, le code change souvent. En copiant d'abord `composer.json` et `composer.lock`, Docker garde en cache la couche de `composer install`, même si un fichier PHP change.
>
> À la deuxième construction sans modification, toutes les couches viennent du cache : 1,5 s.
>
> Tout ce qui est dans le dossier servi par Apache peut être demandé par un navigateur. Avec `public/`, la base `data/pret.sqlite`, la configuration et `vendor/` restent inaccessibles.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> *Rédigé avec l'aide de l'IA.*
>
> La même image peut servir partout, avec des réglages différents, sans modifier le code ni reconstruire. Ici, la même ligne de `config.php` marche avec Docker (variable fournie) et sans Docker (chemin par défaut).
>
> `docker compose down` supprime les conteneurs et le réseau, mais garde les volumes. `docker compose down -v` supprime aussi les volumes, donc les données sont perdues.

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> *Rédigé avec l'aide de l'IA.*
>
> `docker volume inspect` donne `/var/lib/docker/volumes/seance-06_donnees/_data`. Ce dossier n'est pas dans Windows : il est dans la machine Linux de Docker Desktop (distribution WSL `docker-desktop`).
>
> Seule la base mérite un volume. Le code et `vendor/` sont dans l'image, et les erreurs vont dans les logs de Docker.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> *Rédigé avec l'aide de l'IA.*
>
> La moindre modification d'un fichier changerait la couche `COPY . .`, donc toutes les suivantes seraient refaites. `composer install` téléchargerait à nouveau les dépendances à chaque construction, soit environ 4,5 s de plus.

### Explication des fichiers fournis

*Rédigée avec l'IA.*

`docker/apache.conf` :

| Ligne | Rôle |
|---|---|
| `<Directory /var/www/html/public>` ... `</Directory>` | Les réglages s'appliquent à ce dossier |
| `AllowOverride None` | Apache ne cherche pas de fichier `.htaccess` |
| `Require all granted` | Tout visiteur peut lire ce dossier |
| `FallbackResource /index.php` | Une adresse sans fichier correspondant est confiée à `index.php`, donc à Flight |

`docker/entrypoint.sh` :

| Ligne | Rôle |
|---|---|
| `#!/bin/sh` | Le script est exécuté par `sh` |
| `set -e` | Il s'arrête à la première erreur |
| `cd /var/www/html` | Il se place dans le dossier de l'application |
| `if [ ! -f "${DB_FILE:-data/pret.sqlite}" ]; then` ... `fi` | Si le fichier de la base n'existe pas (`DB_FILE`, ou `data/pret.sqlite` par défaut) |
| `echo "Première exécution : ..."` | Écrit un message dans les logs |
| `runuser -u www-data -- php init.php` | Crée la base avec l'utilisateur d'Apache, pour qu'il puisse écrire dedans |
| `exec "$@"` | Remplace le script par la commande de `CMD`, ici Apache |

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | 200, page d'accueil (`accueil-docker.png`). Fonctionne aussi depuis un clone neuf du dépôt | Oui |
| Logs du premier démarrage : création de la base | `Première exécution : création de la base`, puis `Base créée : 4 équipements` | Oui |
| Logs d'un second démarrage : pas de recréation | Aucune de ces deux lignes | Oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Oui, le prêt est présent (`pret-apres-down-up.png`) | Oui |
| `docker compose down -v` puis `docker compose up` : état de la base | Base recréée avec les 4 équipements de départ, prêt perdu | Oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | `/` et `/equipements` répondent 200, une adresse inconnue 404 | Oui |
| `php tests/modeles.php` sur la machine hôte | 23 vérifications, 23 réussies | Oui |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** : avec volume, le prêt est conservé. Avec `down -v`, il est perdu et le message de création revient dans les logs. Sans volume, un simple `down` suffit à le perdre.
- **Expérience B : durée de la 2e construction sans modification** : 1,5 s, contre 66 s la première fois (téléchargement de l'image PHP compris).
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** : pour la vue, les couches 11 à 14 sur 14, à partir de `COPY . .` (2,5 s). Pour `composer.json`, les couches 9 à 14, dont `composer install` (7,2 s).
- **Expérience B : taille de l'image et couche la plus lourde** : 775 Mo. La plus lourde (365 Mo) vient de l'image PHP officielle : ses outils de compilation. La plus lourde ajoutée par mon `Dockerfile` fait 38 Mo : Git et unzip.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

L'IA a écrit le code à partir de mes choix de conception et m'a aidé à rédiger les réponses. Aucune question technique notée.

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `error during connect: Get "http://%2F%2F.%2Fpipe%2FdockerDesktopLinuxEngine/v1.51/info": open //./pipe/dockerDesktopLinuxEngine: The system cannot find the file specified.` | Docker Desktop était fermé | L'ouvrir | Vérifier `docker info` avant de commencer |
| `PDOException : SQLSTATE[HY000] [14] unable to open database file` dans `app/Core/Database.php:14` (panne provoquée pour tester) | Base remplacée par un dossier | Base remise en place. Le visiteur n'a vu que notre page 500 | Lire `docker compose logs web` |
| `curl: (22) The requested URL returned error: 403` dans le contrôle de santé (panne provoquée pour tester) | `public/index.php` déplacé | Fichier remis en place, le service redevient `healthy` | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, contrôle de santé
- **Démarche suivie** : `healthcheck` dans `docker-compose.yml`. Toutes les 10 s, `curl` demande `/` dans le conteneur. Après 3 échecs, le service est déclaré `unhealthy`. *(Code écrit avec l'IA.)*
- **Résultat** (captures dans `journal/seance-06/captures/`) : `docker compose ps` affiche `healthy` en 6 s environ. Page cassée exprès : `unhealthy` en 30 s environ, puis `healthy` après réparation. Pas de capture pour ce défi.
- **Limites constatées** : `/` ne lit pas la base, donc une base cassée n'est pas détectée. Docker signale la panne, mais ne redémarre pas le conteneur.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

*Corrigé rédigé avec l'IA, donc pas de mémoire.*

**1. Différence entre une image et un conteneur**

> Une image est un modèle en lecture seule. Un conteneur est ce modèle en train de tourner.

**2. Rôle d'un volume et exemple de donnée à y placer**

> Un volume garde les données quand le conteneur est supprimé. Par exemple, on y met la base SQLite.

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> Docker refait toutes les étapes placées après celle qui a changé.

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Pour changer un réglage sans toucher au code.

**5. À quoi sert un fichier `.dockerignore` ?**

> À ne pas copier certains fichiers dans l'image, comme `.git`, `vendor` ou les bases.

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> Un avantage : le projet tourne pareil sur toutes les machines.
>
> Une limite : Docker prend de la place et de la mémoire. Ici, l'image fait 775 Mo.

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 80 %
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite est un simple fichier local, intégré à l'application. Un serveur de base de données est un service séparé, accessible par le réseau.
  2. SQLite gère mal plusieurs écritures en même temps, car il verrouille le fichier entier. Un serveur gère les accès simultanés.
  3. SQLite ne demande ni installation ni compte utilisateur. Un serveur demande de la configuration, mais offre des droits d'accès et des sauvegardes avancées.
- **Question à poser en début de séance 7** : aucune

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☑ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☑ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☑ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☑ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☑ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-06/` du dépôt public
- [x] Captures dans `journal/seance-06/captures/`
- [x] Sources placées dans `seance-06/`, commits poussés
- [x] Tag `seance-06` créé et poussé
