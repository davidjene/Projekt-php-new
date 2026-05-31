<?php

/**
 * PARTIAL: Breadcrumb navigace
 *
 * Očekává proměnnou:
 *   $breadcrumbs (array) – pole kroků, každý krok je:
 *     ['label' => 'Text', 'url' => 'odkaz.php']   ← klikatelný krok
 *     ['label' => 'Text']                          ← aktuální stránka (poslední)
 *
 * Příklad:
 *   $breadcrumbs = [
 *       ['label' => 'Domů',     'url' => 'index.php'],
 *       ['label' => 'Kategorie','url' => 'kategorie.php'],
 *       ['label' => 'Produkty'],
 *   ];
 */

$breadcrumbs ??= [];

if ($breadcrumbs === []) return;

?>
<div class="breadcrumb">
    <div class="container">
        <?php foreach ($breadcrumbs as $i => $crumb): ?>
            <?php if ($i > 0): ?>
                <span class="separator">/</span>
            <?php endif; ?>
            <?php if (isset($crumb['url'])): ?>
                <a href="<?= htmlspecialchars($crumb['url']) ?>"><?= htmlspecialchars($crumb['label']) ?></a>
            <?php else: ?>
                <span class="current"><?= htmlspecialchars($crumb['label']) ?></span>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
