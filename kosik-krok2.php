<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$cart = new Cart();

if ($cart->isEmpty() || !isset($_SESSION['order_address'])) {
    header('Location: kosik-krok1.php');
    exit;
}

$shippingRepo = new ShippingMethodRepository();
$paymentRepo  = new PaymentMethodRepository();

// Zpracování formuláře – uložení výběru a přechod na krok 3
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['next_step'])) {
    $shippingId = (int) ($_POST['shipping'] ?? 0);
    $paymentId  = (int) ($_POST['payment'] ?? 0);

    $shipping = $shippingRepo->getById($shippingId);
    $payment  = $paymentRepo->getById($paymentId);

    if ($shipping !== null && $payment !== null) {
        $_SESSION['order_shipping'] = $shippingId;
        $_SESSION['order_payment']  = $paymentId;
        header('Location: kosik-krok3.php');
        exit;
    }

    $formError = 'Vyberte způsob dopravy a platby.';
}

$shippingMethods = $shippingRepo->getAll();
$paymentMethods  = $paymentRepo->getAll();

$items         = $cart->getItems();
$totalPrice    = $cart->getTotalPrice();
$cartItemCount = $cart->getTotalQuantity();
$pageTitle     = 'Košík – Krok 2: Doprava a platba | ClimbZone';
$activeNav     = '';
$breadcrumbs   = [
    ['label' => 'Domů',    'url' => 'index.php'],
    ['label' => 'Košík – Krok 2'],
];

$selectedShipping = (int) ($_SESSION['order_shipping'] ?? ($shippingMethods[0]?->id ?? 0));
$selectedPayment  = (int) ($_SESSION['order_payment']  ?? ($paymentMethods[0]?->id  ?? 0));

// Výpočet celkové ceny s dopravou a platbou
$shippingObj = $shippingRepo->getById($selectedShipping);
$paymentObj  = $paymentRepo->getById($selectedPayment);
$shippingCost = $shippingObj?->price ?? 0;
$paymentCost  = $paymentObj?->price  ?? 0;
$totalWithShipping = $totalPrice + $shippingCost + $paymentCost;

?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/breadcrumb.php'; ?>

<main>
    <section class="cart-section">
        <div class="container">
            <h1 class="page-title">Nákupní košík</h1>

            <div class="steps-progress">
                <div class="step completed">
                    <div class="step-number">✓</div>
                    <div class="step-label">Adresa</div>
                </div>
                <div class="step-line completed"></div>
                <div class="step active">
                    <div class="step-number">2</div>
                    <div class="step-label">Doprava a platba</div>
                </div>
                <div class="step-line"></div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-label">Shrnutí</div>
                </div>
            </div>

            <div class="cart-content">
                <div class="cart-main">
                    <div class="step-header">
                        <h2>2. Doprava a platba</h2>
                        <p>Vyberte způsob dopravy a platby</p>
                    </div>

                    <?php if (!empty($formError)): ?>
                        <div class="form-errors"><p class="error-msg">⚠ <?= htmlspecialchars($formError) ?></p></div>
                    <?php endif; ?>

                    <form method="post">
                        <!-- Doprava -->
                        <div class="selection-section">
                            <h3>Způsob dopravy</h3>
                            <div class="selection-options">
                                <?php foreach ($shippingMethods as $method): ?>
                                <div class="option-card">
                                    <input type="radio" name="shipping" value="<?= $method->id ?>"
                                        <?= ($selectedShipping === $method->id) ? 'checked' : '' ?> required>
                                    <div class="option-content">
                                        <div class="option-icon">📦</div>
                                        <div class="option-info">
                                            <strong><?= htmlspecialchars($method->name) ?></strong>
                                            <span><?= htmlspecialchars($method->deliveryDays) ?></span>
                                        </div>
                                        <div class="option-price <?= $method->isFree() ? 'free' : '' ?>">
                                            <?= $method->isFree() ? 'Zdarma' : number_format($method->price, 0, ',', ' ') . ' Kč' ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Platba -->
                        <div class="selection-section">
                            <h3>Způsob platby</h3>
                            <div class="selection-options">
                                <?php foreach ($paymentMethods as $method): ?>
                                <div class="option-card">
                                    <input type="radio" name="payment" value="<?= $method->id ?>"
                                        <?= ($selectedPayment === $method->id) ? 'checked' : '' ?> required>
                                    <div class="option-content">
                                        <div class="option-icon">💳</div>
                                        <div class="option-info">
                                            <strong><?= htmlspecialchars($method->name) ?></strong>
                                        </div>
                                        <div class="option-price <?= $method->price == 0 ? 'free' : '' ?>">
                                            <?= $method->price == 0 ? 'Zdarma' : '+' . number_format($method->price, 0, ',', ' ') . ' Kč' ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="step-buttons">
                            <a href="kosik-krok1.php" class="btn-back">← Zpět na adresu</a>
                            <button type="submit" name="next_step" class="btn-next">Pokračovat na shrnutí</button>
                        </div>
                    </form>
                </div>

                <aside class="cart-sidebar">
                    <div class="cart-summary">
                        <h3>Souhrn objednávky</h3>
                        <div class="summary-line">
                            <span>Produkty (<?= $cartItemCount ?> ks)</span>
                            <span><?= number_format($totalPrice, 0, ',', ' ') ?> Kč</span>
                        </div>
                        <div class="summary-line">
                            <span>Doprava</span>
                            <span><?= $shippingCost == 0 ? 'Zdarma' : number_format($shippingCost, 0, ',', ' ') . ' Kč' ?></span>
                        </div>
                        <div class="summary-line">
                            <span>Platba</span>
                            <span><?= $paymentCost == 0 ? 'Zdarma' : '+' . number_format($paymentCost, 0, ',', ' ') . ' Kč' ?></span>
                        </div>
                        <div class="summary-divider"></div>
                        <div class="summary-total">
                            <span>Celkem k úhradě</span>
                            <span><?= number_format($totalWithShipping, 0, ',', ' ') ?> Kč</span>
                        </div>
                        <div class="trust-badges">
                            <div class="trust-item"><span class="trust-icon">✓</span><span>Bezpečná platba</span></div>
                            <div class="trust-item"><span class="trust-icon">✓</span><span>Ověřený e-shop</span></div>
                            <div class="trust-item"><span class="trust-icon">✓</span><span>14denní vrácení</span></div>
                        </div>
                    </div>

                    <div class="cart-items-preview">
                        <h4>Produkty v košíku</h4>
                        <?php foreach ($items as $item): ?>
                        <div class="cart-item-mini">
                            <img src="<?= htmlspecialchars($item->image) ?>" alt="<?= htmlspecialchars($item->productName) ?>">
                            <div class="item-mini-info">
                                <span class="item-mini-name"><?= htmlspecialchars($item->productName) ?></span>
                                <span class="item-mini-price"><?= $item->quantity ?>× <?= number_format($item->unitPrice, 0, ',', ' ') ?> Kč</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
