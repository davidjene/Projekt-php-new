<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$cart          = new Cart();
$pageTitle     = 'Oblíbené produkty – ClimbZone';
$cartItemCount = $cart->getTotalQuantity();
$activeNav     = '';
$breadcrumbs   = [
    ['label' => 'Domů',              'url' => 'index.php'],
    ['label' => 'Oblíbené produkty'],
];

?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/breadcrumb.php'; ?>

<main>
    <section class="wishlist-section">
        <div class="container">
            <div class="wishlist-header">
                <div class="header-content-left">
                    <h1>❤️ Oblíbené produkty</h1>
                </div>
            </div>

            <div class="empty-wishlist">
                <div class="empty-icon">💔</div>
                <h2>Zatím nemáte žádné oblíbené produkty</h2>
                <p>Přidejte si produkty kliknutím na ❤️ a snadno se k nim vraťte</p>
                <a href="produkty.php" class="btn-primary">Procházet produkty</a>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
