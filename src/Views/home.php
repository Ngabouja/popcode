<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Popcode - Projet MVC</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <h1>Liste des éléments</h1>
    <ul>
        <?php foreach ($items as $item): ?>
            <li><?= htmlspecialchars($item['nom'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>

    <button id="btn-load" type="button">Charger via JavaScript</button>
    <div id="js-result" aria-live="polite"></div>
    <script src="/js/app.js" defer></script>
</body>
</html>
