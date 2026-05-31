<?php

/**
 * PARTIAL: Hlavička stránky – ClimbZone
 *
 * Očekává proměnnou:
 *   $pageTitle     (string) – titulek stránky
 *   $activeNav     (string) – aktivní položka navigace: 'home'|'kategorie'|'o-nas'|'kontakt'
 *
 * Volitelně:
 *   $cartItemCount (int)    – počet položek v košíku (výchozí 0)
 */

$pageTitle     ??= 'ClimbZone';
$cartItemCount ??= 0;
$activeNav     ??= '';

?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="../src/assets/css/main.css" />
</head>
<body>

<header>
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <a href="index.php"><h1>⛰️ ClimbZone</h1></a>
            </div>
            <nav>
                <ul class="nav-menu">
                    <li><a href="index.php"<?= $activeNav === 'home'     ? ' class="active"' : '' ?>>Domů</a></li>
                    <li><a href="kategorie.php"<?= $activeNav === 'kategorie' ? ' class="active"' : '' ?>>Kategorie</a></li>
                    <li><a href="o-nas.php"<?= $activeNav === 'o-nas'    ? ' class="active"' : '' ?>>O nás</a></li>
                    <li><a href="kontakt.php"<?= $activeNav === 'kontakt'  ? ' class="active"' : '' ?>>Kontakt</a></li>
                </ul>
            </nav>
            <div class="header-icons">
                <a href="vyhledavani.php" class="icon-link">
                    <span class="icon">🔍</span>
                </a>
                <a href="prihlaseni.php" class="icon-link">
                    <span class="icon">👤</span>
                </a>
                <a href="oblibene.php" class="icon-link">
                    <span class="icon">❤️</span>
                </a>
                <a href="nakupni-kosik.php" class="icon-link cart">
                    <span class="icon">🛒</span>
                    <span class="cart-count"><?= $cartItemCount ?></span>
                </a>
            </div>
        </div>
    </div>
</header>
