# Prêt de matériel

Application de prêt de matériel, projet fil rouge du cours « Harmonisation des compétences » (Master 1).

**Dernière séance faite : 5, Flight PHP.**

| Séance | Sources | Journal |
|---|---|---|
| 1. Site en HTML, CSS et Bootstrap | [`seance-01/`](seance-01/) | [journal](journal/seance-01/journal-seance-01.md) |
| 2. PHP et SQLite | [`seance-02/`](seance-02/) | [journal](journal/seance-02/journal-seance-02.md) |
| 3. Point d'entrée unique et routage | [`seance-03/`](seance-03/) | [journal](journal/seance-03/journal-seance-03.md) |
| 4. MVC fait maison | [`seance-04/`](seance-04/) | [journal](journal/seance-04/journal-seance-04.md) |
| 5. Flight PHP | [`seance-05/`](seance-05/) | [journal](journal/seance-05/journal-seance-05.md) |

## Lancer l'application

Il faut PHP 8.1 ou plus, avec l'extension `pdo_sqlite`, et Composer.

```bash
cd seance-05
composer install
php init.php
php -S localhost:8000 -t public
```

`php init.php` recrée la base avec les données de départ : les prêts ajoutés sont perdus.

`php tests/modeles.php` teste les modèles sur une base temporaire.

Les choix de conception sont expliqués dans [`seance-05/CONCEPTION.md`](seance-05/CONCEPTION.md).
