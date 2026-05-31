<?php

declare(strict_types=1);

/**
 * Detail produktu – ClimbZone
 * URL: produkt.php?slug=nazev-produktu
 */

require_once __DIR__ . '/src/bootstrap.php';

$productRepo = new ProductRepository();
$cart        = new Cart();

// Zpracování přidání do košíku
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $productId = (int) $_POST['product_id'];
    $product   = $productRepo->getById($productId);

    if ($product !== null) {
        // Sestavení varianty z dropdownů
        $variant = '';
        if (isset($_POST['variants']) && is_array($_POST['variants'])) {
            $parts = $_POST['variants'];
            ksort($parts);
            $variantParts = [];
            foreach ($parts as $paramName => $paramValue) {
                $variantParts[] = $paramName . ': ' . $paramValue;
            }
            $variant = implode(', ', $variantParts);
        }

        $cart->add(
            productId:   $product->id,
            productName: $product->name,
            unitPrice:   $product->price,
            image:       $product->image,
            variant:     $variant,
        );
        $_SESSION['last_added_product'] = $product->id;
    }

    header('Location: pridano.php');
    exit;
}

// Načtení produktu
$slug    = trim($_GET['slug'] ?? '');
$product = $slug !== '' ? $productRepo->getBySlug($slug) : null;

if ($product === null) {
    http_response_code(404);
    $pageTitle     = 'Produkt nenalezen – ClimbZone';
    $cartItemCount = $cart->getTotalQuantity();
    $activeNav     = '';
    $breadcrumbs   = [
        ['label' => 'Domů', 'url' => 'index.php'],
        ['label' => 'Produkt nenalezen'],
    ];
    require __DIR__ . '/partials/header.php';
    require __DIR__ . '/partials/breadcrumb.php';
    echo '<main><section class="error-section"><div class="container"><h1>Produkt nenalezen</h1><p>Zkuste se vrátit na <a href="kategorie.php">kategorie</a>.</p></div></section></main>';
    require __DIR__ . '/partials/footer.php';
    exit;
}

$images         = $productRepo->getImages($product->id);
$params         = $productRepo->getParameters($product->id);
$selectableParams = array_filter($params, fn(ProductParameterDTO $p) => $p->isSelectable());
$infoParams       = array_filter($params, fn(ProductParameterDTO $p) => !$p->isSelectable());

$pageTitle     = $product->name . ' – ClimbZone';
$cartItemCount = $cart->getTotalQuantity();
$activeNav     = '';
$breadcrumbs   = [
    ['label' => 'Domů',     'url' => 'index.php'],
    ['label' => 'Kategorie','url' => 'kategorie.php'],
];
if (!empty($product->categoryName)) {
    // Zkusíme najít slug kategorie přes CategoryRepository
    try {
        $categoryRepo = new CategoryRepository();
        $allCats      = $categoryRepo->getAll();
        foreach ($allCats as $cat) {
            if ($cat->name === $product->categoryName) {
                $breadcrumbs[] = ['label' => $cat->name, 'url' => 'produkty.php?kategorie=' . $cat->slug];
                break;
            }
        }
    } catch (\Throwable) {}
}
$breadcrumbs[] = ['label' => $product->name];

?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/breadcrumb.php'; ?>

<main>
    <section class="product-detail">
        <div class="container">
            <div class="detail-grid">
                <!-- Levá strana – galerie -->
                <div class="product-gallery">
                    <div class="main-image-container">
                        <img
                            id="main-image"
                            src="<?= htmlspecialchars($product->image) ?>"
                            alt="<?= htmlspecialchars($product->name) ?>"
                        />
                        <?php if ($product->hasDiscount()): ?>
                            <div class="image-badges">
                                <span class="badge-detail sale">-<?= $product->getDiscountPercent() ?> %</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($images !== []): ?>
                    <div class="thumbnail-gallery">
                        <?php foreach ($images as $img): ?>
                        <div class="thumbnail">
                            <img src="<?= htmlspecialchars($img->image) ?>" alt="<?= htmlspecialchars($product->name) ?>" />
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Pravá strana – info -->
                <div class="product-info-detail">
                    <div class="product-header">
                        <?php if (!empty($product->categoryName)): ?>
                            <span class="brand-badge"><?= htmlspecialchars($product->categoryName) ?></span>
                        <?php endif; ?>
                        <h1 class="product-title"><?= htmlspecialchars($product->name) ?></h1>
                    </div>

                    <!-- Cena -->
                    <div class="price-section">
                        <div class="price-info">
                            <div class="current-price"><?= number_format($product->price, 0, ',', ' ') ?> Kč</div>
                            <?php if ($product->hasDiscount()): ?>
                                <div class="old-price-detail"><?= number_format($product->originalPrice, 0, ',', ' ') ?> Kč</div>
                                <div class="price-save">Ušetříte <?= number_format($product->originalPrice - $product->price, 0, ',', ' ') ?> Kč</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Popis -->
                    <div class="short-description">
                        <p><?= htmlspecialchars($product->description) ?></p>
                    </div>

                    <!-- Formulář – výběr variant + přidání do košíku -->
                    <form method="post">
                        <input type="hidden" name="product_id" value="<?= $product->id ?>">

                        <div class="product-parameters">
                            <?php if ($selectableParams !== []): ?>
                                <h2>Vyberte variantu</h2>
                                <?php foreach ($selectableParams as $param): ?>
                                <div class="parameter-group">
                                    <label class="parameter-label" for="variant-<?= htmlspecialchars($param->name) ?>">
                                        <?= htmlspecialchars($param->name) ?>:
                                    </label>
                                    <select
                                        name="variants[<?= htmlspecialchars($param->name) ?>]"
                                        id="variant-<?= htmlspecialchars($param->name) ?>"
                                        class="parameter-select"
                                        required
                                    >
                                        <option value="">-- Vyberte --</option>
                                        <?php foreach ($param->getOptions() as $option): ?>
                                            <option value="<?= htmlspecialchars($option) ?>"><?= htmlspecialchars($option) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <!-- Akční tlačítka -->
                        <div class="action-buttons">
                            <button type="submit" name="add_to_cart" class="btn-add-to-cart" style="margin-top: 0px">
                                <span class="cart-icon">🛒</span>
                                Přidat do košíku
                            </button>
                        </div>
                    </form>

                    <!-- Doplňující info -->
                    <div class="additional-info">
                        <div class="info-item">
                            <span class="info-icon">🚚</span>
                            <div class="info-text">
                                <strong>Doprava zdarma</strong>
                                <span>při nákupu nad 2 000 Kč</span>
                            </div>
                        </div>
                        <div class="info-item">
                            <span class="info-icon">↩️</span>
                            <div class="info-text">
                                <strong>Vrácení do 30 dnů</strong>
                                <span>bez udání důvodu</span>
                            </div>
                        </div>
                        <div class="info-item">
                            <span class="info-icon">✓</span>
                            <div class="info-text">
                                <strong>Záruka 2 roky</strong>
                                <span>na veškeré vady</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Záložky s parametry a popisem -->
            <?php if ($infoParams !== []): ?>
            <div class="product-tabs">
                <div class="tabs-header">
                    <button class="tab-btn active" data-tab="description">Popis</button>
                    <button class="tab-btn" data-tab="specifications">Specifikace</button>
                </div>
                <div class="tabs-content">
                    <div class="tab-panel active" id="description">
                        <p><?= htmlspecialchars($product->description) ?></p>
                    </div>
                    <div class="tab-panel" id="specifications">
                        <table class="params-table">
                            <?php foreach ($infoParams as $param): ?>
                            <tr>
                                <th><?= htmlspecialchars($param->name) ?></th>
                                <td><?= htmlspecialchars($param->value) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
