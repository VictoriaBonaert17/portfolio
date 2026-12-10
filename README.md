# Portfolio PHP MVC

## Lancer
    php -S localhost:8000 -t public
Puis ouvrir http://localhost:8000
Il faut PHP 8.0 ou plus, avec l'extension pdo_sqlite.

## Structure
    public/          seul dossier accessible depuis le web (index.php, CSS)
    core/            routeur, contrôleur de base, connexion PDO
    app/controllers  reçoivent la requête et choisissent la vue
    app/models       accès aux données (SQL)
    app/views        HTML
    config/          tes informations personnelles
    data/            schéma SQL et base SQLite

## Personnaliser
- Infos, parcours et compétences : config/config.php
- Projets : data/schema.sql (rechargé automatiquement, les messages sont conservés)

## Images et liens d'un projet
- Images : copier les fichiers dans public/img/projets/, puis écrire leurs noms
  dans la colonne `images`, un par ligne.
- Liens : colonne `liens`, un par ligne, au format  Texte | https://adresse
- PDF : copier le fichier dans public/docs/, puis  Rapport | docs/rapport.pdf

## À savoir
- Les messages du formulaire sont enregistrés dans la table `message`, aucun e-mail n'est envoyé.
- En ligne, la racine web doit être `public/` et `data/` doit être accessible en écriture.
# portfolio
