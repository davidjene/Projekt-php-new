<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$cart          = new Cart();
$pageTitle     = 'O nás – ClimbZone';
$cartItemCount = $cart->getTotalQuantity();
$activeNav     = 'o-nas';
$breadcrumbs   = [
    ['label' => 'Domů',  'url' => 'index.php'],
    ['label' => 'O nás'],
];

?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/breadcrumb.php'; ?>

<main>
    <section class="about-hero">
        <div class="container">
            <h1 class="page-title">O ClimbZone</h1>
            <p class="page-subtitle">Váš spolehlivý partner pro horolezecké dobrodružství</p>
        </div>
    </section>

    <section class="our-story">
        <div class="container">
            <div class="story-content">
                <div class="story-text">
                    <h2>Náš příběh</h2>
                    <p>ClimbZone vznikl z lásky k horám a lezení. Každý den se snažíme nabídnout
                    zákazníkům ty nejlepší produkty od renomovaných světových značek jako Petzl,
                    Black Diamond, Mammut, Edelrid a mnoho dalších.</p>
                    <p>Naše motto je jednoduché: <strong>„Bezpečnost a kvalita na prvním místě."</strong></p>
                </div>
                <?php if (file_exists(__DIR__ . '/assets/images/o-nas.jpg')): ?>
                <div class="story-image">
                    <img src="assets/images/o-nas.jpg" alt="Naše prodejna">
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="our-values">
        <div class="container">
            <h2 class="section-title">Naše hodnoty</h2>
            <div class="values-grid">
                <div class="value-card"><div class="value-icon">🎯</div><h3>Kvalita</h3><p>Nabízíme pouze ověřené produkty od špičkových výrobců.</p></div>
                <div class="value-card"><div class="value-icon">🛡️</div><h3>Bezpečnost</h3><p>Všechny produkty splňují mezinárodní certifikace UIAA a CE.</p></div>
                <div class="value-card"><div class="value-icon">💡</div><h3>Odbornost</h3><p>Náš tým tvoří aktivní lezci s mnohaletými zkušenostmi.</p></div>
                <div class="value-card"><div class="value-icon">❤️</div><h3>Zákaznický servis</h3><p>Staráme se o každého zákazníka individuálně.</p></div>
                <div class="value-card"><div class="value-icon">🌍</div><h3>Udržitelnost</h3><p>Spolupracujeme s výrobci, kteří respektují životní prostředí.</p></div>
                <div class="value-card"><div class="value-icon">🤝</div><h3>Komunita</h3><p>Podporujeme lezeckou komunitu a sponzorujeme mladé talenty.</p></div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item"><div class="stat-number">10+</div><div class="stat-label">Let na trhu</div></div>
                <div class="stat-item"><div class="stat-number">15 000+</div><div class="stat-label">Spokojených zákazníků</div></div>
                <div class="stat-item"><div class="stat-number">5 000+</div><div class="stat-label">Produktů v nabídce</div></div>
                <div class="stat-item"><div class="stat-number">50+</div><div class="stat-label">Světových značek</div></div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Připraveni na dobrodružství?</h2>
                <p>Prohlédněte si naši nabídku a vyberte si to nejlepší vybavení pro vaše výpravy.</p>
                <div class="cta-buttons">
                    <a href="kategorie.php" class="btn-cta-primary">Prohlédnout kategorie</a>
                    <a href="kontakt.php" class="btn-cta-secondary">Kontaktujte nás</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
