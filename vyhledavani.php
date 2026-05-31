<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$productRepo = new ProductRepository();
$cart        = new Cart();

// Zpracování přidání do košíku
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $productId = (int) $_POST['product_id'];
    $product   = $productRepo->getById($productId);
    if ($product !== null) {
        $cart->add(
            productId:   $product->id,
            productName: $product->name,
            unitPrice:   $product->price,
            image:       $product->image,
        );
    }
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

$query   = trim($_GET['q'] ?? '');
$results = $query !== '' ? $productRepo->search($query) : [];

$pageTitle     = $query !== '' ? 'Hledání: ' . htmlspecialchars($query) . ' – ClimbZone' : 'Vyhledávání – ClimbZone';
$cartItemCount = $cart->getTotalQuantity();
$activeNav     = '';
$breadcrumbs   = [
    ['label' => 'Domů',        'url' => 'index.php'],
    ['label' => 'Vyhledávání'],
];

?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/breadcrumb.php'; ?>

<main>
    <section class="search-section">
        <div class="container">
            <h1 class="page-title">Vyhledávání</h1>

            <!-- Vyhledávací formulář -->
            <form method="get" action="vyhledavani.php" class="search-form-large">
                <div class="search-input-group">
                    <input
                        type="search"
                        name="q"
                        value="<?= htmlspecialchars($query) ?>"
                        placeholder="Hledejte produkty, značky, kategorie..."
                        class="search-input-large"
                        autofocus
                    >
                    <button type="submit" class="search-btn-large">🔍 Hledat</button>
                </div>
            </form>

            <?php if ($query !== ''): ?>
                <p class="search-results-info">
                    <?php if ($results !== []): ?>
                        Nalezeno <strong><?= count($results) ?></strong> výsledků pro „<?= htmlspecialchars($query) ?>"
                    <?php else: ?>
                        Pro „<?= htmlspecialchars($query) ?>" nebyl nalezen žádný produkt.
                    <?php endif; ?>
                </p>

                <?php if ($results !== []): ?>
                <div class="products-grid">
                    <?php foreach ($results as $product): ?>
                    <article class="product-card">
                        <div class="product-image">
                            <a href="produkt.php?slug=<?= htmlspecialchars($product->slug) ?>">
                                <img src="<?= htmlspecialchars($product->image) ?>" alt="<?= htmlspecialchars($product->name) ?>">
                            </a>
                            <?php if ($product->hasDiscount()): ?>
                                <span class="badge sale">-<?= $product->getDiscountPercent() ?> %</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <?php if (!empty($product->categoryName)): ?>
                                <span class="product-category"><?= htmlspecialchars($product->categoryName) ?></span>
                            <?php endif; ?>
                            <h3>
                                <a href="produkt.php?slug=<?= htmlspecialchars($product->slug) ?>">
                                    <?= htmlspecialchars($product->name) ?>
                                </a>
                            </h3>
                            <p class="product-description"><?= htmlspecialchars($product->description) ?></p>
                            <div class="product-price">
                                <span class="price"><?= number_format($product->price, 0, ',', ' ') ?> Kč</span>
                                <?php if ($product->hasDiscount()): ?>
                                    <span class="old-price"><?= number_format($product->originalPrice, 0, ',', ' ') ?> Kč</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if ($product->hasVariants): ?>
                            <a href="produkt.php?slug=<?= htmlspecialchars($product->slug) ?>" class="btn-add-to-cart">Vybrat variantu</a>
                        <?php else: ?>
                            <form method="post">
                                <input type="hidden" name="product_id" value="<?= $product->id ?>">
                                <button type="submit" name="add_to_cart" class="btn-add-to-cart">Přidat do košíku</button>
                            </form>
                        <?php endif; ?>
                    </article>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="no-results">
                    <p>Zkuste upravit hledaný výraz nebo si prohlédněte naše <a href="kategorie.php">kategorie</a>.</p>
                </div>
                <?php endif; ?>
            <?php else: ?>
                <p class="search-hint">Zadejte hledaný výraz pro zobrazení produktů.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
