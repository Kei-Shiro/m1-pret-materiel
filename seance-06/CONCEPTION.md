# Conception de la séance 6

L'application tourne dans un conteneur, sans changer de comportement. Le squelette du `Dockerfile`, les fichiers de `docker/`, le volume `donnees`, le port 8080 et la lecture de `DB_FILE` avec `getenv()` sont imposés par le TP. Les choix ci-dessous ne le sont pas.

| Décision | Choix | Raison | Alternative écartée |
|---|---|---|---|
| Journal des erreurs | `error_log()`, donc le journal de PHP | Se lit avec `docker compose logs web`, et le volume ne contient que la base | Garder `data/erreurs.log` : survit à `down`, mais grossit sans fin |
| Valeur de `DB_FILE` | Écrite dans `docker-compose.yml` | Ce n'est pas un secret, et c'est un chemin du conteneur, pas de la machine | Fichier `.env` : un fichier à copier avant le premier lancement |
| Accès à l'application | `127.0.0.1:8080:80` | Pas de connexion, et les noms des emprunteurs sont affichés | `8080:80` : ouvert aux autres appareils du réseau |
| Réglages de PHP | `php.ini-production` activé dans l'image | Sans `php.ini`, PHP peut montrer le détail d'une erreur au visiteur | `Dockerfile` du TP tel quel : une ligne de moins, mais ce risque reste |
| Défi | B, contrôle de santé | Le même mécanisme pourra servir à attendre PostgreSQL en séance 7 | A : réorganise le `Dockerfile` ; C : `entrypoint.sh` exige root ; D : le dossier monté peut masquer `vendor/` |
| CSRF | Pas de protection, limite connue | La séance ne change pas le comportement de l'application | Jeton en session : plus sûr, mais change les deux formulaires et ajoute un refus 403 |

## Détails

- Les tests définissent `DB_FILE` avant `config.php` : leur base temporaire passe avant la variable d'environnement.
- `.gitattributes` garde `entrypoint.sh` avec des fins de ligne Linux, même si Git est réglé pour Windows.
- `.dockerignore` écarte aussi les fichiers de travail (`.gitignore`, `CONCEPTION.md`), en plus de la liste du TP.
- Le contrôle de santé interroge `/`, qui ne lit pas la base : il prouve qu'Apache et PHP répondent, rien de plus.
