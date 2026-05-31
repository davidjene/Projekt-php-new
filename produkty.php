<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$productRepo  = new ProductRepository();
$categoryRepo = new CategoryRepository();
$cart         = new Cart();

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
        $_SESSION['last_added_product'] = $product->id;
        header('Location: pridano.php');
        exit;
    }
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

// Načtení produktů podle parametrů URL
$categorySlug = trim($_GET['kategorie'] ?? '');
$searchQuery  = trim($_GET['q'] ?? '');
$onlySale     = isset($_GET['slevy']);

if ($searchQuery !== '') {
    $products     = $productRepo->search($searchQuery);
    $pageHeading  = 'Výsledky hledání: ' . htmlspecialchars($searchQuery);
} elseif ($categorySlug !== '') {
    $products     = $productRepo->getByCategorySlug($categorySlug);
    $category     = $categoryRepo->getBySlug($categorySlug);
    $pageHeading  = $category?->name ?? htmlspecialchars($categorySlug);
} else {
    $products     = $productRepo->getFeatured(limit: 30);
    $pageHeading  = 'Všechny produkty';
}

// Filtr slevy
if ($onlySale) {
    $products = array_filter($products, fn($p) => $p->hasDiscount());
}

$pageTitle     = $pageHeading . ' – ClimbZone';
$cartItemCount = $cart->getTotalQuantity();
$activeNav     = 'kategorie';
$breadcrumbs   = [
    ['label' => 'Domů',     'url' => 'index.php'],
    ['label' => 'Kategorie','url' => 'kategorie.php'],
    ['label' => $pageHeading],
];

$categories = $categoryRepo->getAll();

?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/breadcrumb.php'; ?>

<main>
    <section class="products-listing">
        <div class="container">
            <div class="listing-header">
                <div class="listing-title-section">
                    <h1 class="listing-title"><?= htmlspecialchars($pageHeading) ?></h1>
                    <span class="listing-count"><?= count($products) ?> produktů</span>
                </div>
            </div>

            <div class="listing-content">
                <!-- Boční panel s filtry -->
                <aside class="filters-sidebar">
                    <div class="filters-header">
                        <h2>Filtrovat</h2>
                        <a href="produkty.php" class="filter-reset">Vymazat vše</a>
                    </div>

                    <form method="get" action="produkty.php">
                        <!-- Kategorie -->
                        <div class="filter-group">
                            <h3 class="filter-title">Kategorie</h3>
                            <div class="filter-options">
                                <?php foreach ($categories as $cat): ?>
                                <label class="filter-checkbox">
                                    <input type="radio" name="kategorie" value="<?= htmlspecialchars($cat->slug) ?>"
                                        <?= ($categorySlug === $cat->slug) ? 'checked' : '' ?>>
                                    <span><?= htmlspecialchars($cat->name) ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Slevy -->
                        <div class="filter-group">
                            <h3 class="filter-title">Akce</h3>
                            <label class="filter-checkbox">
                                <input type="checkbox" name="slevy" value="1" <?= $onlySale ? 'checked' : '' ?>>
                                <span>Pouze zboží ve slevě</span>
                            </label>
                        </div>

                        <button type="submit" class="apply-filter-btn">Použít filtry</button>
                    </form>
                </aside>

                <!-- Produktová mřížka -->
                <div class="products-area">
                    <?php if ($products === []): ?>
                        <div class="no-products">
                            <p>Žádné produkty nebyly nalezeny.</p>
                            <a href="produkty.php" class="btn-primary">Zobrazit vše</a>
                        </div>
                    <?php else: ?>
                        <div class="products-grid">
                            <?php foreach ($products as $product): ?>
                            <article class="product-card">
                                <div class="product-image">
                                    <a href="produkt.php?slug=<?= htmlspecialchars($product->slug) ?>">
                                        <img src="<?= htmlspecialchars($product->image) ?>" alt="<?= htmlspecialchars($product->name) ?>" />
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
                                    <a href="produkt.php?slug=<?= htmlspecialchars($product->slug) ?>" class="btn-add-to-cart">
                                        Vybrat variantu
                                    </a>
                                <?php else: ?>
                                    <form method="post">
                                        <input type="hidden" name="product_id" value="<?= $product->id ?>">
                                        <button type="submit" name="add_to_cart" class="btn-add-to-cart">
                                            Přidat do košíku
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
