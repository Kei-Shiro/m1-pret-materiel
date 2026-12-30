# Prêt de matériel

Application de prêt de matériel, projet fil rouge du cours « Harmonisation des compétences » (Master 1).

**Dernière séance faite : 6, Docker.**

| Séance | Sources | Journal |
|---|---|---|
| 1. Site en HTML, CSS et Bootstrap | [`seance-01/`](seance-01/) | [journal](journal/seance-01/journal-seance-01.md) |
| 2. PHP et SQLite | [`seance-02/`](seance-02/) | [journal](journal/seance-02/journal-seance-02.md) |
| 3. Point d'entrée unique et routage | [`seance-03/`](seance-03/) | [journal](journal/seance-03/journal-seance-03.md) |
| 4. MVC fait maison | [`seance-04/`](seance-04/) | [journal](journal/seance-04/journal-seance-04.md) |
| 5. Flight PHP | [`seance-05/`](seance-05/) | [journal](journal/seance-05/journal-seance-05.md) |
| 6. Docker | [`seance-06/`](seance-06/) | [journal](journal/seance-06/journal-seance-06.md) |

## Lancer l'application avec Docker

```bash
cd seance-06
docker compose up --build
```

L'application est sur http://localhost:8080, avec sa base déjà créée. `docker compose down` l'arrête et garde les prêts, `docker compose down -v` les supprime aussi.

## Lancer l'application sans Docker

Il faut PHP 8.1 ou plus, avec l'extension `pdo_sqlite`, et Composer.

```bash
cd seance-06
composer install
php init.php
php -S localhost:8000 -t public
```

`php init.php` recrée la base avec les données de départ : les prêts ajoutés sont perdus.

`php tests/modeles.php` teste les modèles sur une base temporaire.

Les choix de conception sont expliqués dans [`seance-06/CONCEPTION.md`](seance-06/CONCEPTION.md).
