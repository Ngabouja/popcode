# Popcode

Structure MVC PHP avec Composer, PDO et JavaScript. Le projet se trouve directement à la racine de ce dépôt; il n'y a pas de dossier `mon-projet/` à créer.

## Structure

```text
popcode/
├── composer.json
├── public/                 # Seul dossier exposé par le serveur web
│   ├── .htaccess
│   ├── index.php           # Point d'entrée et routes
│   ├── css/style.css
│   └── js/app.js
└── src/
    ├── Config/Database.php
    ├── Core/Router.php
    ├── Controllers/HomeController.php
    ├── Models/ItemModel.php
    └── Views/home.php
```

## Démarrage

Depuis la racine du dépôt, générez l'autoloader Composer :

```powershell
composer install
```

Configurez la connexion MySQL dans l'environnement avant de démarrer le serveur. Exemple PowerShell (adaptez les valeurs à votre base) :

```powershell
$env:DB_DSN = "mysql:host=127.0.0.1;dbname=popcode;charset=utf8mb4"
$env:DB_USER = "root"
$env:DB_PASSWORD = ""
php -S localhost:8000 -t public
```

Ouvrez ensuite <http://localhost:8000>. Le serveur PHP intégré sert les routes applicatives via `public/index.php`; pour Apache, `public/.htaccess` fournit les règles de réécriture.

La page et l'API d'exemple utilisent une table `items` :

```sql
CREATE TABLE items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    description TEXT NOT NULL
);
```

L'API `GET /api/items` renvoie les éléments au format JSON.
