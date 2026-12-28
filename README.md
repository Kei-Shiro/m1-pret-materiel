# Prêt de matériel

Application de prêt de matériel, projet fil rouge du cours « Harmonisation des compétences » (Master 1).

**Dernière séance faite : 3, point d'entrée unique et routage.**

| Séance | Sources | Journal |
|---|---|---|
| 1. Site en HTML, CSS et Bootstrap | [`seance-01/`](seance-01/) | [journal](journal/seance-01/journal-seance-01.md) |
| 2. PHP et SQLite | [`seance-02/`](seance-02/) | [journal](journal/seance-02/journal-seance-02.md) |
| 3. Point d'entrée unique et routage | [`seance-03/`](seance-03/) | [journal](journal/seance-03/journal-seance-03.md) |

## Lancer l'application

Il faut PHP 8.1 ou plus, avec l'extension `pdo_sqlite`.

```bash
cd seance-03
php init.php
php -S localhost:8000 -t public
```

`php init.php` recrée la base avec les données de départ : les prêts ajoutés sont perdus.

Les choix de conception sont expliqués dans [`seance-03/CONCEPTION.md`](seance-03/CONCEPTION.md).
