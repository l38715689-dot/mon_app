Projet Pharmacie — initialisation locale

Fichiers ajoutés:
- init_pharmacie.sql : script SQL pour créer la base `pharmacie` et tables de base
- setup_db.php : exécute `init_pharmacie.sql` via PHP (navigateur ou CLI)
- seed_medicaments.php : insère des produits exemples dans `medicaments`

Instructions rapides:
1) Via phpMyAdmin ou MySQL CLI, importer `init_pharmacie.sql`, ou lancer:

```bash
# depuis le dossier du projet (Windows / Laragon)
php setup_db.php
```

2) Pour insérer des données d'exemple:

```bash
php seed_medicaments.php
```

Remarques supplémentaires:
- Le fichier `db.php` a été ajouté pour centraliser la connexion à la base de données; les scripts `inventaire.php` et `seed_medicaments.php` l'utilisent.

3) Ouvrir l'interface dans le navigateur:

http://localhost/react/inventaire.php

Remarques:
- Les scripts utilisent l'utilisateur MySQL `root` sans mot de passe (Laragon par défaut). Ajustez `setup_db.php` et `seed_medicaments.php` si nécessaire.
- Je ne peux pas exécuter ces commandes depuis cet environnement — lancez-les localement et dites-moi les messages d'erreur si vous en avez.
