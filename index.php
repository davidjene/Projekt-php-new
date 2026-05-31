<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$productRepo = new ProductRepository();
$cart        = new Cart();

// Zpracování přidání do košíku z této stránky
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

$featuredProducts = $productRepo->getFeatured(limit: 6);
$pageTitle        = 'Horolezecké vybavení – Domů | ClimbZone';
$cartItemCount    = $cart->getTotalQuantity();
$activeNav        = 'home';

?>
<?php require __DIR__ . '/partials/header.php'; ?>

<!-- Hlavní banner -->
<section class="hero-banner">
    <div class="banner-content">
        <h2>Zdolej každý vrchol!</h2>
        <p>Profesionální horolezecké vybavení pro ty nejnáročnější výzvy</p>
        <a href="kategorie.php" class="btn-primary">Objevit vybavení</a>
    </div>
</section>

<!-- Přehled kategorií -->
<section class="categories">
    <div class="container">
        <h2 class="section-title">To nejdůležitější z naší nabídky</h2>
        <div class="categories-grid">
            <?php
            $categoryRepo = new CategoryRepository();
            $categories   = $categoryRepo->getAll();
            $categoryIcons = ['🧗', '🎒', '👟', '🧥', '🪖', '🧰'];
            foreach ($categories as $i => $cat):
            ?>
            <div class="category-card">
                <div class="category-icon"><?= $categoryIcons[$i] ?? '📦' ?></div>
                <h3><?= htmlspecialchars($cat->name) ?></h3>
                <p><?= htmlspecialchars($cat->description ?? '') ?></p>
                <a href="produkty.php?kategorie=<?= htmlspecialchars($cat->slug) ?>" class="category-link">Zobrazit</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Doporučené produkty -->
<section class="products">
    <div class="container">
        <h2 class="section-title">Naše novinky</h2>
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <a href="produkt.php?slug=<?= htmlspecialchars($product->slug) ?>">
                        <img src="<?= htmlspecialchars($product->image) ?>" alt="<?= htmlspecialchars($product->name) ?>" />
                    </a>
                    <?php if ($product->hasDiscount()): ?>
                        <span class="badge sale">-<?= $product->getDiscountPercent() ?> %</span>
                    <?php else: ?>
                        <span class="badge">Novinka</span>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <h3><?= htmlspecialchars($product->name) ?></h3>
                    <p class="product-description"><?= htmlspecialchars($product->description) ?></p>
                    <div class="product-price">
                        <span class="price"><?= number_format($product->price, 0, ',', ' ') ?> Kč</span>
                        <?php if ($product->hasDiscount()): ?>
                            <span class="old-price"><?= number_format($product->originalPrice, 0, ',', ' ') ?> Kč</span>
                        <?php endif; ?>
                    </div>
                    <?php if ($product->hasVariants): ?>
                        <a href="produkt.php?slug=<?= htmlspecialchars($product->slug) ?>" class="btn-add-to-cart">Vybrat variantu</a>
                    <?php else: ?>
                        <form method="post">
                            <input type="hidden" name="product_id" value="<?= $product->id ?>">
                            <button type="submit" name="add_to_cart" class="btn-add-to-cart">Přidat do košíku</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
