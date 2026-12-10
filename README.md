# Disquaire virtuel – SAE 301

Visite virtuelle d'un magasin de vinyles : chaque porte mène à un genre musical (Pop, Rock, Électro, Rap), chaque pièce présente 5 artistes à découvrir dans les bacs.

**Équipe** : Happy Dagba (cheffe de groupe, dev), Annah Chantemesse, Joris Maurin, Kenan Zeybek, Matéo Sabadel.

## Technologies
HTML5, CSS3, JavaScript natif · PHP 8 orienté objet (MVC) · MariaDB / MySQL (PDO) · sans CMS ni framework.

## Installation en local
1. Installer XAMPP, démarrer Apache et MySQL.
2. Cloner le dépôt dans `C:\xampp\htdocs\vinyles`.
3. Dans phpMyAdmin, créer la base `vinyles` puis importer `sql/schema.sql` et `sql/seed.sql`.
4. Copier `config/config.example.php` en `config/config.php`.
5. Ouvrir `http://localhost/vinyles/public/`.

## Règles de travail
- Jamais de push direct sur `main`.
- Une branche par tâche : `feature/nom-de-la-tache` (ex. `feature/mon-bac`).
- Messages de commit clairs : « Ajoute la page Mon bac ».
- Ouvrir une pull request ; Happy relit et fusionne.
