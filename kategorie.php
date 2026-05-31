<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$categoryRepo  = new CategoryRepository();
$cart          = new Cart();

$categories    = $categoryRepo->getAll();
$pageTitle     = 'Kategorie – ClimbZone';
$cartItemCount = $cart->getTotalQuantity();
$activeNav     = 'kategorie';
$breadcrumbs   = [
    ['label' => 'Domů',     'url' => 'index.php'],
    ['label' => 'Kategorie'],
];

// Ikony a popisy ke kategoriím (záloha, pokud nejsou v DB)
$categoryIcons = [
    'lezeni'       => '🧗',
    'obuv'         => '👟',
    'batohy'       => '🎒',
    'obleceni'     => '🧥',
    'bezpecnost'   => '🪖',
    'doplnky'      => '🧰',
    'via-ferrata'  => '⛓️',
    'skialp'       => '⛷️',
];

?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/breadcrumb.php'; ?>

<main>
    <section class="categories-page">
        <div class="container">
            <h1 class="page-title">Kategorie produktů</h1>
            <p class="page-subtitle">Vyberte si kategorii a objevte naši nabídku horolezeckého vybavení</p>

            <div class="categories-grid-large">
                <?php foreach ($categories as $cat): ?>
                <div class="category-tile">
                    <a href="produkty.php?kategorie=<?= htmlspecialchars($cat->slug) ?>" class="category-link-tile">
                        <?php if (!empty($cat->image)): ?>
                        <div class="category-image-wrapper">
                            <img src="<?= htmlspecialchars($cat->image) ?>" alt="<?= htmlspecialchars($cat->name) ?>" />
                            <div class="category-overlay">
                                <span class="category-count">Zobrazit produkty</span>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="category-content">
                            <h2><?= ($categoryIcons[$cat->slug] ?? '📦') . ' ' . htmlspecialchars($cat->name) ?></h2>
                            <?php if (!empty($cat->description)): ?>
                                <p><?= htmlspecialchars($cat->description) ?></p>
                            <?php endif; ?>
                            <span class="category-btn">Zobrazit produkty</span>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Oblíbené kategorie -->
    <section class="recommended-categories">
        <div class="container">
            <h2 class="section-title">Nejoblíbenější kategorie</h2>
            <div class="small-categories-grid">
                <div class="small-category-card">
                    <a href="produkty.php?novinky=1">
                        <div class="small-icon">🆕</div>
                        <h3>Novinky</h3>
                    </a>
                </div>
                <div class="small-category-card">
                    <a href="produkty.php?slevy=1">
                        <div class="small-icon">🏷️</div>
                        <h3>Slevy</h3>
                    </a>
                </div>
                <div class="small-category-card">
                    <a href="produkty.php">
                        <div class="small-icon">⭐</div>
                        <h3>Bestsellery</h3>
                    </a>
                </div>
                <div class="small-category-card">
                    <a href="produkty.php">
                        <div class="small-icon">📦</div>
                        <h3>Sety</h3>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
