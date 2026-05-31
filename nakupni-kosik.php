<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$productRepo = new ProductRepository();
$cart        = new Cart();

// Zpracování akcí košíku
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_quantity'])) {
        $productId = (int) $_POST['product_id'];
        $quantity  = (int) $_POST['quantity'];
        $variant   = $_POST['variant'] ?? '';
        $cart->updateQuantity(productId: $productId, quantity: $quantity, variant: $variant);
    }

    if (isset($_POST['remove_item'])) {
        $productId = (int) $_POST['product_id'];
        $variant   = $_POST['variant'] ?? '';
        $cart->remove(productId: $productId, variant: $variant);
    }

    if (isset($_POST['clear_cart'])) {
        $cart->clear();
    }

    header('Location: nakupni-kosik.php');
    exit;
}

$items         = $cart->getItems();
$totalPrice    = $cart->getTotalPrice();
$pageTitle     = 'Nákupní košík – ClimbZone';
$cartItemCount = $cart->getTotalQuantity();
$activeNav     = '';
$breadcrumbs   = [
    ['label' => 'Domů',           'url' => 'index.php'],
    ['label' => 'Nákupní košík'],
];

// Doporučené produkty (pro prázdný i plný košík)
$recommended = $productRepo->getFeatured(limit: 4);

?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/breadcrumb.php'; ?>

<main>
    <section class="cart-page-section">
        <div class="container">
            <h1 class="page-title">Nákupní košík</h1>
            <p class="page-subtitle">Zkontrolujte si obsah košíku před dokončením objednávky</p>

            <?php if ($cart->isEmpty()): ?>
                <!-- Prázdný košík -->
                <div class="empty-cart">
                    <div class="empty-icon">🛒</div>
                    <h2>Váš košík je prázdný</h2>
                    <p>Přidejte si produkty a pokračujte v nákupu</p>
                    <a href="produkty.php" class="btn-primary">Začít nakupovat</a>
                </div>
            <?php else: ?>
            <div class="cart-layout">
                <!-- Levá strana – produkty -->
                <div class="cart-items-section">
                    <div class="cart-header">
                        <h2>Produkty v košíku (<?= $cartItemCount ?>)</h2>
                        <form method="post" style="display:inline;">
                            <button type="submit" name="clear_cart" class="btn-clear-cart"
                                onclick="return confirm('Opravdu vyprázdnit košík?')">
                                Vyprázdnit košík
                            </button>
                        </form>
                    </div>

                    <?php foreach ($items as $item): ?>
                    <div class="cart-item">
                        <div class="item-image">
                            <img src="<?= htmlspecialchars($item->image) ?>" alt="<?= htmlspecialchars($item->productName) ?>" />
                        </div>
                        <div class="item-details">
                            <h3 class="item-name"><?= htmlspecialchars($item->productName) ?></h3>
                            <?php if ($item->variant !== ''): ?>
                                <p class="item-variant"><?= htmlspecialchars($item->variant) ?></p>
                            <?php endif; ?>
                            <div class="item-stock in-stock">✓ Skladem</div>
                        </div>
                        <div class="item-quantity">
                            <label>Množství:</label>
                            <form method="post" class="quantity-form">
                                <input type="hidden" name="product_id" value="<?= $item->productId ?>">
                                <input type="hidden" name="variant" value="<?= htmlspecialchars($item->variant) ?>">
                                <div class="quantity-controls">
                                    <button type="submit" name="update_quantity" class="qty-btn minus"
                                        onclick="this.previousElementSibling.previousElementSibling.value = Math.max(0, parseInt(document.getElementById('qty-<?= $item->productId ?>-<?= md5($item->variant) ?>').value) - 1)">
                                        -
                                    </button>
                                    <input
                                        type="number"
                                        id="qty-<?= $item->productId ?>-<?= md5($item->variant) ?>"
                                        name="quantity"
                                        value="<?= $item->quantity ?>"
                                        min="0"
                                        max="10"
                                        class="qty-input"
                                    />
                                    <button type="submit" name="update_quantity" class="qty-btn plus">+</button>
                                </div>
                                <button type="submit" name="update_quantity" class="btn-update-qty">Aktualizovat</button>
                            </form>
                        </div>
                        <div class="item-price-section">
                            <div class="item-price"><?= number_format($item->getTotalPrice(), 0, ',', ' ') ?> Kč</div>
                            <div class="item-unit-price">(<?= number_format($item->unitPrice, 0, ',', ' ') ?> Kč/ks)</div>
                        </div>
                        <form method="post">
                            <input type="hidden" name="product_id" value="<?= $item->productId ?>">
                            <input type="hidden" name="variant" value="<?= htmlspecialchars($item->variant) ?>">
                            <button type="submit" name="remove_item" class="btn-remove-item">×</button>
                        </form>
                    </div>
                    <?php endforeach; ?>

                    <div class="continue-shopping">
                        <a href="produkty.php" class="btn-continue">← Pokračovat v nákupu</a>
                    </div>
                </div>

                <!-- Pravá strana – souhrn -->
                <aside class="order-summary">
                    <div class="summary-card">
                        <h3>Souhrn objednávky</h3>

                        <?php foreach ($items as $item): ?>
                        <div class="summary-row">
                            <span><?= htmlspecialchars($item->productName) ?> (<?= $item->quantity ?>×)</span>
                            <span><?= number_format($item->getTotalPrice(), 0, ',', ' ') ?> Kč</span>
                        </div>
                        <?php endforeach; ?>

                        <div class="summary-divider"></div>

                        <div class="summary-row subtotal">
                            <span>Celkem (bez dopravy):</span>
                            <span><?= number_format($totalPrice, 0, ',', ' ') ?> Kč</span>
                        </div>

                        <div class="summary-note">Doprava a platba bude vybrána v dalším kroku</div>

                        <a href="kosik-krok1.php" class="btn-checkout">Pokračovat k objednávce →</a>

                        <!-- Doprava zdarma -->
                        <?php if ($totalPrice >= 2000): ?>
                        <div class="free-shipping-box">
                            <p class="shipping-title">🚚 <strong>Doprava zdarma!</strong></p>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 100%"></div>
                            </div>
                            <p class="shipping-text">✓ Máte nárok na dopravu zdarma</p>
                        </div>
                        <?php else: ?>
                        <div class="free-shipping-box">
                            <?php $remaining = 2000 - $totalPrice; ?>
                            <p>🚚 Do dopravy zdarma zbývá <strong><?= number_format($remaining, 0, ',', ' ') ?> Kč</strong></p>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?= min(100, (int)(($totalPrice / 2000) * 100)) ?>%"></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="security-box">
                        <h4>🔒 Bezpečný nákup</h4>
                        <ul class="security-list">
                            <li>SSL šifrování</li>
                            <li>14denní vrácení zboží</li>
                            <li>Ověřený e-shop</li>
                        </ul>
                    </div>
                </aside>
            </div>
            <?php endif; ?>

            <!-- Doporučené produkty -->
            <div class="recommended-section">
                <h2>Zákazníci také kupují</h2>
                <div class="recommended-grid">
                    <?php foreach ($recommended as $product): ?>
                    <div class="recommended-card">
                        <img src="<?= htmlspecialchars($product->image) ?>" alt="<?= htmlspecialchars($product->name) ?>" />
                        <h4><a href="produkt.php?slug=<?= htmlspecialchars($product->slug) ?>"><?= htmlspecialchars($product->name) ?></a></h4>
                        <div class="rec-price"><?= number_format($product->price, 0, ',', ' ') ?> Kč</div>
                        <?php if ($product->hasVariants): ?>
                            <a href="produkt.php?slug=<?= htmlspecialchars($product->slug) ?>" class="btn-add-to-cart">Vybrat variantu</a>
                        <?php else: ?>
                            <form method="post" action="nakupni-kosik.php">
                                <input type="hidden" name="product_id" value="<?= $product->id ?>">
                                <button type="submit" name="add_to_cart" class="btn-add-to-cart">Přidat do košíku</button>
                            </form>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
