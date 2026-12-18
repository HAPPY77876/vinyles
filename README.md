# Vinyland – disquaire virtuel (SAE 301)

Visite virtuelle d'un magasin de vinyles. Le visiteur choisit son humeur au comptoir, passe une porte (Pop, Rock, Électro, Rap), fouille les bacs de 5 artistes, écoute les titres sur Spotify et repart avec le récapitulatif de sa visite à la caisse.

**Équipe :** Happy Dagba, Annah Chantemesse, Joris Maurin, Kenan Zeybek, Matéo Sabadel.

## Technologies
HTML5, CSS3, JavaScript natif (modules) · PHP 8.2 orienté objet, MVC fait main · MariaDB / MySQL avec PDO · API JSON sous `/api` · sans CMS ni framework.

## Installation en local

### 1. Ce qu'il faut
- XAMPP (PHP 8.2 ou plus, MariaDB) ;
- Git.

### 2. Récupérer le projet
Les commandes de ce fichier sont écrites pour l'invite de commandes de Windows (cmd). Dans Git Bash, écrire `/c/xampp/php/php.exe` au lieu de `C:\xampp\php\php.exe`.

```
cd C:\xampp\htdocs
git clone https://github.com/HAPPY77876/vinyles.git
cd vinyles
```

### 3. Créer la base de données
1. Dans le panneau XAMPP, démarrer **MySQL**.
2. Dans phpMyAdmin (http://localhost/phpmyadmin), créer une base **`vinyles`** en `utf8mb4_unicode_ci`.
3. Onglet **Importer** : importer `sql/schema.sql` (les 12 tables), puis `sql/seed.sql` (le catalogue : 4 portes, 20 artistes, 40 disques).

### 4. Les réglages
Copier `config/config.example.php` et renommer la copie en `config/config.php`. Avec XAMPP, les accès par défaut (`root`, sans mot de passe) marchent tels quels.

`config/config.php` n'est **jamais envoyé sur GitHub** (il est dans `.gitignore`) : c'est là que vont les mots de passe et les clés.

### 5. Créer le compte administrateur
Le dépôt est public : aucun compte admin n'y est écrit. On le crée dans le terminal, à la racine du projet :
```
C:\xampp\php\php.exe sql/creer-admin.php
```
Le script demande le pseudo, l'e-mail et le mot de passe (8 caractères minimum, dont 1 chiffre), puis l'enregistre haché (bcrypt).

### 6. Lancer le site
À la racine du projet :
```
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public public/index.php
```
Puis ouvrir **http://127.0.0.1:8000** dans le navigateur. Le back-office est sur http://127.0.0.1:8000/admin.

Laisser le terminal ouvert pendant la visite ; **Ctrl + C** arrête le serveur.

### 7. Option Spotify (facultative)
Sans clés, le site marche normalement : seule l'option « Ajouter à ma playlist » est indisponible. Pour l'activer, mettre le Client ID et le Client Secret de l'application Spotify dans `config/config.php`. Spotify refuse `localhost` : il faut ouvrir le site sur **127.0.0.1**, comme ci-dessus.

## Tests
- Tests des classes (règles de gestion) : `C:\xampp\php\php.exe tests/test-modeles.php`.
- Tests du site, à faire un par un : [docs/cahier-de-recette.md](docs/cahier-de-recette.md).

## Organisation du dépôt
| Dossier | Contenu |
|---|---|
| `public/` | point d'entrée (`index.php`), CSS, JavaScript, images |
| `templates/` | les pages (et `templates/admin/` pour le back-office) |
| `src/` | le code PHP : `Core` (routeur, base, sécurité), `Model` (classes métier), `Repository` (requêtes SQL), `Api` et `Controller` |
| `sql/` | création de la base, catalogue, création de l'admin |
| `config/` | réglages (`config.php`, non versionné) |
| `docs/` | prompts IA de chacun, cahier de recette, UML, wireframes |
| `tests/` | tests des classes |

## Règles de travail
- Jamais de push direct sur `main` ni sur `dev`.
- Une branche par tâche : `feature/nom-de-la-tache` (ex. `feature/mon-bac`).
- Messages de commit clairs : « Ajoute la page Mon bac ».
- Une Pull Request vers `dev` ; Happy relit et fusionne.
- Chacun note ses prompts IA dans son fichier : [docs/prompts.md](docs/prompts.md).