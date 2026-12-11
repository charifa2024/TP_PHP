<?php
// Heure du Maroc pour toutes les dates affichées par PHP
date_default_timezone_set('Africa/Casablanca');

// Échappe un texte avant de l'afficher (protection contre les failles XSS)
function e($texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

// Début de page : <head>, bandeau et titre
function entete(string $surtitre, string $titre, string $description = '', string $racine = '../'): void
{
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · TP PHP &amp; MySQL</title>
    <link rel="stylesheet" href="<?= $racine ?>style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>
<header class="hero">
    <div class="hero-inner">
        <nav class="topbar">
            <a class="logo" href="<?= $racine ?>index.php">TP PHP <span>&amp;</span> MySQL</a>
            <?php if ($racine !== ''): ?>
                <a class="back" href="<?= $racine ?>index.php">← Tous les TP</a>
            <?php endif; ?>
        </nav>
        <p class="kicker"><?= e($surtitre) ?></p>
        <h1><?= e($titre) ?></h1>
        <?php if ($description !== ''): ?>
            <p class="lead"><?= e($description) ?></p>
        <?php endif; ?>
    </div>
</header>
<main class="container">
    <?php
}

// Fin de page
function pied(): void
{
    ?>
</main>
<footer class="footer">Développement web dynamique — PHP &amp; MySQL</footer>
</body>
</html>
    <?php
}
