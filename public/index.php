<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;

use App\Controllers\LanguageController;
use App\Controllers\RoundController;
use App\Controllers\UserController;

$router = new Router();

$router->get('/api/languages', [LanguageController::class, 'getActiveLanguages']);
$router->get('/api/languages/{info}', [LanguageController::class, 'getLanguageByInfo']);
$router->post('/api/languages', [LanguageController::class, 'createLanguage']);

$router->post('/api/users', [UserController::class, 'createUser']);
$router->post('/api/auth/login', [UserController::class, 'authUser']);
$router->post('/api/logout', [UserController::class, 'logout']);

$router->post('/api/game', [RoundController::class, 'registerRound']);
$router->patch('/api/game', [RoundController::class, 'checkLanguageValidity']);

header("Access-Control-Allow-Origin: http://127.0.0.1:5500");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, UUID");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
    header('Content-Type: application/json; charset=utf-8');
    session_start();
    $router->dispatch();
    exit;
}
// 
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Icon de la page -->
    <link
        rel="shortcut icon"
        href="/public/assets/logo-pop-code.png"
        type="image/x-icon" />

    <!-- Css globale -->
    <link rel="stylesheet" href="css/main.css" />

    <!-- Css de la page -->
    <link rel="stylesheet" href="css/style.css" />

    <!-- Font "Space Grotesk" -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&display=swap"
        rel="stylesheet" />

    <!-- Font "Ubuntu" -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap"
        rel="stylesheet" />

    <!-- Font "Space Mono" -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400;1,700&display=swap"
        rel="stylesheet" />
</head>

<body>
    <main>
        <img src="assets/logo-pop-code.png" alt="popcorde logo">
        <h1 class="SpaceMono">27</h1>
        <div class="main-div">
            <p class="ubuntu inverseOutline">REFERENCES DE</p>
            <p class="ubuntu inverseOutline">LANGAGES DE PROGRAMMATION</p>
            <p class="ubuntu inverseOutline">A RETROUVER</p>
        </div>
        <button class="SpaceGrotesk inverseOutline" id="commencerPartie">COMMENCER UNE PARTIE</button>
    </main>
    <dialog id="loginDialog">
        <article>
            <button id="closeModal">x</button>
            <form action="POST">
                <label for="username" class="SpaceGrotesk">
                    Nom d'utilisateur
                    <input type="text" id="username" class="SpaceGrotesk">
                </label>
                <label for="password" class="SpaceGrotesk">
                    Mot de passe
                    <input type="password" id="password" class="SpaceGrotesk">
                </label>
            </form>
            <a href="pages/jeu.php" class="ubuntu">Continuer en tant qu'invité</a>
        </article>
    </dialog>
    <script src="js/app.js">
    </script>
</body>

</html>