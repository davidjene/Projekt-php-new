<?php

declare(strict_types=1);

http_response_code(404);

require_once __DIR__ . '/src/bootstrap.php';

$cart          = new Cart();
$pageTitle     = 'Stránka nenalezena – ClimbZone';
$cartItemCount = $cart->getTotalQuantity();
$activeNav     = '';

?>
<?php require __DIR__ . '/partials/header.php'; ?>

<main>
    <section class="error-section">
        <div class="container">
            <div class="error-content">
                <div class="error-icon">🏔️</div>
                <h1 class="error-code">404</h1>
                <h2 class="error-title">Stránka nenalezena</h2>
                <p class="error-message">
                    Omlouváme se, ale stránka, kterou hledáte, neexistuje nebo byla přesunuta.
                    Možná jste se ztratili v horách?
                </p>
                <div class="error-actions">
                    <a href="index.php" class="btn-primary">Zpět na úvodní stránku</a>
                    <a href="kategorie.php" class="btn-secondary">Procházet kategorie</a>
                </div>
                <div class="error-suggestions">
                    <h3>Možná hledáte:</h3>
                    <ul>
                        <li><a href="produkty.php">Naše produkty</a></li>
                        <li><a href="kategorie.php">Kategorie vybavení</a></li>
                        <li><a href="kontakt.php">Kontaktujte nás</a></li>
                        <li><a href="vyhledavani.php">Vyhledávání</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
