<?php

/**
 * PARTIAL: Produktová karta – ClimbZone
 *
 * Očekává proměnnou:
 *   $product (ProductDTO) – produkt k zobrazení
 *
 * Pokud má produkt volitelné varianty, zobrazí se odkaz „Vybrat variantu"
 * místo přímého tlačítka „Přidat do košíku".
 */

?>
<article class="product-card">
    <div class="product-image">
        <a href="produkt.php?slug=<?= htmlspecialchars($product->slug) ?>">
            <img
                src="<?= htmlspecialchars($product->image) ?>"
                alt="<?= htmlspecialchars($product->name) ?>"
            />
        </a>

        <?php if ($product->hasDiscount()): ?>
            <span class="badge sale">-<?= $product->getDiscountPercent() ?> %</span>
        <?php endif; ?>

        <div class="product-badges">
            <span class="stock-badge in-stock">Skladem</span>
        </div>
    </div>

    <div class="product-info">
        <?php if (!empty($product->categoryName)): ?>
            <div class="product-brand"><?= htmlspecialchars($product->categoryName) ?></div>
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
    </div>
</article>
