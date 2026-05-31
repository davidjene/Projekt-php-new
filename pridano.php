<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$productRepo = new ProductRepository();
$cart        = new Cart();

/**
 * Tato stránka se zobrazí po přidání produktu do košíku.
 * Produkt může být předán buď přes session (po POST redirectu)
 * nebo přes GET parametr slug.
 */

// Načtení naposledy přidaného produktu (uloženého v session při přidání)
$lastProductId = $_SESSION['last_added_product'] ?? null;
$product       = $lastProductId !== null ? $productRepo->getById((int) $lastProductId) : null;

// Fallback: slug z URL
if ($product === null && isset($_GET['slug'])) {
    $product = $productRepo->getBySlug(trim($_GET['slug']));
}

$items         = $cart->getItems();
$totalPrice    = $cart->getTotalPrice();
$cartItemCount = $cart->getTotalQuantity();
$recommended   = $productRepo->getFeatured(limit: 4);

$pageTitle   = 'Přidáno do košíku – ClimbZone';
$activeNav   = '';
$breadcrumbs = [
    ['label' => 'Domů',     'url' => 'index.php'],
    ['label' => 'Přidáno do košíku'],
];

?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/breadcrumb.php'; ?>

<main>
    <section class="added-to-cart-section">
        <div class="container">
            <!-- Úspěšná zpráva -->
            <div class="success-box">
                <div class="success-content">
                    <div class="success-icon">✓</div>
                    <div class="success-text">
                        <h1>Skvělá volba!</h1>
                        <p class="success-message">Produkt byl úspěšně přidán do košíku</p>
                    </div>
                </div>
            </div>

            <div class="content-grid">
                <!-- Levá strana – přidaný produkt -->
                <div class="added-product-section">
                    <div class="section-header">
                        <span class="section-icon">📦</span>
                        <h2>Přidaný produkt</h2>
                    </div>

                    <?php if ($product !== null): ?>
                    <div class="product-detail-card">
                        <div class="product-image-wrapper">
                            <img src="<?= htmlspecialchars($product->image) ?>" alt="<?= htmlspecialchars($product->name) ?>">
                            <span class="in-stock-badge">✓ Skladem</span>
                        </div>
                        <div class="product-info">
                            <?php if (!empty($product->categoryName)): ?>
                                <div class="product-brand"><?= htmlspecialchars($product->categoryName) ?></div>
                            <?php endif; ?>
                            <h3><?= htmlspecialchars($product->name) ?></h3>
                            <p class="product-description"><?= htmlspecialchars($product->description) ?></p>
                            <div class="product-price-row">
                                <span class="price-label">Cena:</span>
                                <span class="product-price"><?= number_format($product->price, 0, ',', ' ') ?> Kč</span>
                                <?php if ($product->hasDiscount()): ?>
                                    <span class="old-price"><?= number_format($product->originalPrice, 0, ',', ' ') ?> Kč</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <p>Produkt byl přidán do košíku.</p>
                    <?php endif; ?>

                    <div class="action-buttons">
                        <a href="produkty.php" class="btn-continue-shopping">
                            <span class="btn-icon">←</span>
                            <span>Pokračovat v nákupu</span>
                        </a>
                        <a href="nakupni-kosik.php" class="btn-go-to-cart">
                            <span>Přejít do košíku</span>
                            <span class="btn-icon">→</span>
                        </a>
                    </div>
                </div>

                <!-- Pravá strana – souhrn košíku -->
                <aside class="cart-summary-sidebar">
                    <div class="cart-summary-box">
                        <h3>Váš košík</h3>

                        <div class="cart-items-count">
                            <span class="count-icon">🛒</span>
                            <span class="count-text"><?= $cartItemCount ?> <?= $cartItemCount === 1 ? 'položka' : ($cartItemCount < 5 ? 'položky' : 'položek') ?> v košíku</span>
                        </div>

                        <?php foreach ($items as $item): ?>
                        <div class="summary-line">
                            <span><?= htmlspecialchars($item->productName) ?> (<?= $item->quantity ?>×)</span>
                            <span><?= number_format($item->getTotalPrice(), 0, ',', ' ') ?> Kč</span>
                        </div>
                        <?php endforeach; ?>

                        <div class="summary-divider"></div>

                        <div class="summary-total">
                            <span>Mezisoučet:</span>
                            <span class="total-price"><?= number_format($totalPrice, 0, ',', ' ') ?> Kč</span>
                        </div>

                        <a href="kosik-krok1.php" class="btn-checkout">Dokončit objednávku</a>

                        <!-- Progress bar doprava zdarma -->
                        <?php if ($totalPrice >= 2000): ?>
                        <div class="free-shipping-notice">
                            <p>🚚 <strong>Doprava zdarma!</strong></p>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 100%"></div>
                            </div>
                            <p class="progress-text">✓ Máte nárok na dopravu zdarma!</p>
                        </div>
                        <?php else: ?>
                        <div class="free-shipping-notice">
                            <?php $remaining = 2000 - $totalPrice; ?>
                            <p>🚚 Do dopravy zdarma zbývá <strong><?= number_format($remaining, 0, ',', ' ') ?> Kč</strong></p>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?= min(100, (int)(($totalPrice / 2000) * 100)) ?>%"></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="trust-box">
                        <h4>Bezpečný nákup</h4>
                        <div class="trust-items">
                            <div class="trust-item"><span class="trust-icon">🔒</span><span>SSL šifrování</span></div>
                            <div class="trust-item"><span class="trust-icon">↩️</span><span>14denní vrácení</span></div>
                            <div class="trust-item"><span class="trust-icon">✓</span><span>Ověřený e-shop</span></div>
                        </div>
                    </div>
                </aside>
            </div>

            <!-- Doporučené produkty -->
            <?php if ($recommended !== []): ?>
            <div class="recommended-section">
                <h2>Mohlo by vás také zajímat</h2>
                <div class="recommended-products">
                    <?php foreach ($recommended as $rec): ?>
                    <?php if ($product === null || $rec->id !== $product->id): ?>
                    <div class="recommended-product-card">
                        <img src="<?= htmlspecialchars($rec->image) ?>" alt="<?= htmlspecialchars($rec->name) ?>">
                        <?php if (!empty($rec->categoryName)): ?>
                            <div class="product-brand"><?= htmlspecialchars($rec->categoryName) ?></div>
                        <?php endif; ?>
                        <h4>
                            <a href="produkt.php?slug=<?= htmlspecialchars($rec->slug) ?>">
                                <?= htmlspecialchars($rec->name) ?>
                            </a>
                        </h4>
                        <div class="product-price"><?= number_format($rec->price, 0, ',', ' ') ?> Kč</div>
                        <?php if ($rec->hasVariants): ?>
                            <a href="produkt.php?slug=<?= htmlspecialchars($rec->slug) ?>" class="btn-add-product">Vybrat variantu</a>
                        <?php else: ?>
                            <form method="post" action="nakupni-kosik.php">
                                <input type="hidden" name="product_id" value="<?= $rec->id ?>">
                                <button type="submit" name="add_to_cart" class="btn-add-product">Přidat do košíku</button>
                            </form>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
