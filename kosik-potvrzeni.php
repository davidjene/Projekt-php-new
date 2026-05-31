<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$cart = new Cart();

// Pokud neexistuje číslo objednávky, přesměrujeme na domovskou stránku
if (!isset($_SESSION['last_order_id'])) {
    header('Location: index.php');
    exit;
}

$orderId    = (int) $_SESSION['last_order_id'];
$orderPrice = (float) ($_SESSION['last_order_price'] ?? 0);

// Po zobrazení vyčistíme session (aby se potvrzení nezobrazilo znovu)
unset($_SESSION['last_order_id'], $_SESSION['last_order_price']);

$productRepo   = new ProductRepository();
$recommended   = $productRepo->getFeatured(limit: 4);

$pageTitle     = 'Potvrzení objednávky – ClimbZone';
$cartItemCount = $cart->getTotalQuantity();
$activeNav     = '';

?>
<?php require __DIR__ . '/partials/header.php'; ?>

<main>
    <section class="confirmation-section">
        <div class="container">
            <!-- Úspěšná zpráva -->
            <div class="success-banner">
                <h1>Objednávka byla úspěšně odeslána!</h1>
                <p class="success-message">
                    Děkujeme za Váš nákup. Na Váš e-mail jsme odeslali potvrzení objednávky.
                </p>
            </div>

            <!-- Info karty -->
            <div class="order-info-grid">
                <div class="order-info-card">
                    <div class="info-card-header">
                        <span class="info-icon">📦</span>
                        <h3>Číslo objednávky</h3>
                    </div>
                    <div class="info-card-value">#<?= str_pad((string) $orderId, 8, '0', STR_PAD_LEFT) ?></div>
                </div>

                <div class="order-info-card">
                    <div class="info-card-header">
                        <span class="info-icon">📅</span>
                        <h3>Datum objednávky</h3>
                    </div>
                    <div class="info-card-value"><?= date('j. n. Y') ?></div>
                </div>

                <div class="order-info-card">
                    <div class="info-card-header">
                        <span class="info-icon">💰</span>
                        <h3>Celková cena</h3>
                    </div>
                    <div class="info-card-value price"><?= number_format($orderPrice, 0, ',', ' ') ?> Kč</div>
                </div>

                <div class="order-info-card">
                    <div class="info-card-header">
                        <span class="info-icon">🚚</span>
                        <h3>Předpokládané doručení</h3>
                    </div>
                    <div class="info-card-value">2–3 pracovní dny</div>
                </div>
            </div>

            <!-- Co bude dál -->
            <div class="order-summary-section">
                <div class="next-steps">
                    <h3>Co bude dál?</h3>
                    <div class="step-item">
                        <span class="step-number">1</span>
                        <div class="step-text">
                            <strong>Potvrzení e-mailem</strong>
                            <p>Okamžitě jste obdrželi potvrzení</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <span class="step-number">2</span>
                        <div class="step-text">
                            <strong>Balíme zboží</strong>
                            <p>Do 24 hodin připravíme zásilku</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <span class="step-number">3</span>
                        <div class="step-text">
                            <strong>Odeslání</strong>
                            <p>Obdržíte sledovací číslo</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <span class="step-number">4</span>
                        <div class="step-text">
                            <strong>Doručení</strong>
                            <p>Za 2–3 pracovní dny</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Akční tlačítka -->
            <div class="action-buttons-section">
                <a href="index.php" class="btn-primary-action">Pokračovat v nákupu</a>
            </div>

            <!-- Doporučené produkty -->
            <?php if ($recommended !== []): ?>
            <div class="recommended-section">
                <h2>Mohlo by vás zajímat</h2>
                <div class="recommended-products">
                    <?php foreach ($recommended as $product): ?>
                    <div class="recommended-product">
                        <img src="<?= htmlspecialchars($product->image) ?>" alt="<?= htmlspecialchars($product->name) ?>">
                        <h4><?= htmlspecialchars($product->name) ?></h4>
                        <p class="rec-price"><?= number_format($product->price, 0, ',', ' ') ?> Kč</p>
                        <a href="produkt.php?slug=<?= htmlspecialchars($product->slug) ?>" class="btn-rec">Zobrazit</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
